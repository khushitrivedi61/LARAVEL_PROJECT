<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementAttachment;
use App\Models\AnnouncementRead;
use App\Models\Category;
use App\Models\Classroom;
use App\Notifications\AnnouncementUpdatedNotification;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Base query
        if ($user->isTeacher()) {
            $classroomIds = $user->classrooms()->pluck('id')->toArray();
            $userClassrooms = $user->classrooms()->get();
        } else {
            $classroomIds = $user->joinedClassrooms()->pluck('classroom_id')->toArray();
            $userClassrooms = $user->joinedClassrooms()->get();
        }

        $query = Announcement::whereIn('classroom_id', $classroomIds)
            ->with(['classroom.teacher', 'category', 'attachments', 'user'])
            ->withCount(['reads', 'comments']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by classroom
        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Sort order
        $sort = $request->get('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('is_pinned', 'desc')
                  ->orderBy('publication_date', 'asc')
                  ->orderBy('id', 'asc');
        } else {
            $query->orderBy('is_pinned', 'desc')
                  ->orderBy('publication_date', 'desc')
                  ->orderBy('id', 'desc');
        }

        $announcements = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        // Get read announcement IDs for students
        $readIds = [];
        if ($user->isStudent()) {
            $readIds = $user->announcementReads()->pluck('announcement_id')->toArray();
        }

        return view('announcements.index', compact('announcements', 'categories', 'userClassrooms', 'readIds'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        if (!$user->isTeacher()) {
            abort(403, 'Only teachers can create announcements.');
        }

        $classrooms = $user->classrooms()->get();
        if ($classrooms->isEmpty()) {
            return redirect()->route('classrooms.create')
                ->with('warning', 'Please create a classroom first before publishing announcements.');
        }

        $categories = Category::all();
        $selectedClassroomId = $request->get('classroom_id');

        return view('announcements.create', compact('classrooms', 'categories', 'selectedClassroomId'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isTeacher()) {
            abort(403, 'Only teachers can create announcements.');
        }

        $teacherClassroomIds = $user->classrooms()->pluck('id')->toArray();

        $validated = $request->validate([
            'classroom_id' => ['required', 'integer', 'in:' . implode(',', $teacherClassroomIds)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'publication_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:publication_date'],
            'is_pinned' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'], // 10MB
        ]);

        $announcement = Announcement::create([
            'classroom_id' => $validated['classroom_id'],
            'user_id' => $user->id,
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'publication_date' => $validated['publication_date'],
            'due_date' => $validated['due_date'] ?? null,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $path = $file->store('attachments', 'public');

            AnnouncementAttachment::create([
                'announcement_id' => $announcement->id,
                'file_name' => $originalName,
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        // Notify enrolled students in this classroom
        $classroom = Classroom::with('students')->find($validated['classroom_id']);
        if ($classroom) {
            foreach ($classroom->students as $student) {
                $student->notify(new NewAnnouncementNotification($announcement));
            }
        }

        return redirect()->route('announcements.show', $announcement->id)
            ->with('success', 'Announcement published successfully!');
    }

    public function show(Announcement $announcement)
    {
        $user = Auth::user();
        $classroom = $announcement->classroom;

        // Verify authorization
        $isTeacher = $user->isTeacher() && $classroom->teacher_id === $user->id;
        $isStudent = $user->isStudent() && $classroom->students()->where('user_id', $user->id)->exists();

        if (!$isTeacher && !$isStudent) {
            abort(403, 'You do not have access to this announcement.');
        }

        // If student: record read receipt
        if ($isStudent) {
            AnnouncementRead::firstOrCreate(
                [
                    'announcement_id' => $announcement->id,
                    'user_id' => $user->id,
                ],
                [
                    'read_at' => now(),
                ]
            );
        }

        $announcement->load(['category', 'user', 'attachments', 'comments.user', 'comments.replies.user']);

        // Read receipt analytics for teacher
        $readStats = null;
        if ($isTeacher) {
            $totalStudents = $classroom->students()->count();
            $reads = $announcement->reads()->with('user')->get();
            $readUserIds = $reads->pluck('user_id')->toArray();
            $viewedCount = count($readUserIds);
            $unviewedCount = max(0, $totalStudents - $viewedCount);

            $allStudents = $classroom->students()->get()->map(function ($student) use ($reads) {
                $readRecord = $reads->firstWhere('user_id', $student->id);
                return [
                    'student' => $student,
                    'has_read' => $readRecord !== null,
                    'read_at' => $readRecord?->read_at,
                ];
            });

            $readStats = [
                'total_students' => $totalStudents,
                'viewed_count' => $viewedCount,
                'unviewed_count' => $unviewedCount,
                'percentage' => $totalStudents > 0 ? round(($viewedCount / $totalStudents) * 100) : 0,
                'students' => $allStudents,
            ];
        }

        // Classrooms list for teacher (for move dropdown)
        $teacherClassrooms = $isTeacher ? $user->classrooms()->where('id', '!=', $classroom->id)->get() : collect();

        return view('announcements.show', compact('announcement', 'isTeacher', 'isStudent', 'readStats', 'teacherClassrooms'));
    }

    public function edit(Announcement $announcement)
    {
        $user = Auth::user();
        if ($announcement->user_id !== $user->id) {
            abort(403, 'Only the announcement author can edit this post.');
        }

        $classrooms = $user->classrooms()->get();
        $categories = Category::all();
        $announcement->load('attachments');

        return view('announcements.edit', compact('announcement', 'classrooms', 'categories'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $user = Auth::user();
        if ($announcement->user_id !== $user->id) {
            abort(403, 'Only the author can update this announcement.');
        }

        $teacherClassroomIds = $user->classrooms()->pluck('id')->toArray();

        $validated = $request->validate([
            'classroom_id' => ['required', 'integer', 'in:' . implode(',', $teacherClassroomIds)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'publication_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'is_pinned' => ['nullable', 'boolean'],
            'remove_attachment' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
        ]);

        $announcement->update([
            'classroom_id' => $validated['classroom_id'],
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'publication_date' => $validated['publication_date'],
            'due_date' => $validated['due_date'] ?? null,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        // Remove old attachment if requested
        if ($request->boolean('remove_attachment')) {
            foreach ($announcement->attachments as $att) {
                Storage::disk('public')->delete($att->file_path);
                $att->delete();
            }
        }

        // Add new attachment
        if ($request->hasFile('attachment')) {
            // Delete old attachments first
            foreach ($announcement->attachments as $att) {
                Storage::disk('public')->delete($att->file_path);
                $att->delete();
            }

            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $path = $file->store('attachments', 'public');

            AnnouncementAttachment::create([
                'announcement_id' => $announcement->id,
                'file_name' => $originalName,
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        // Notify enrolled students of update
        $classroom = $announcement->classroom;
        foreach ($classroom->students as $student) {
            $student->notify(new AnnouncementUpdatedNotification($announcement));
        }

        return redirect()->route('announcements.show', $announcement->id)
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $user = Auth::user();
        if ($announcement->user_id !== $user->id) {
            abort(403, 'Only the author can delete this announcement.');
        }

        // Clean up attachment files
        foreach ($announcement->attachments as $att) {
            Storage::disk('public')->delete($att->file_path);
        }

        $classroomId = $announcement->classroom_id;
        $title = $announcement->title;
        $announcement->delete();

        return redirect()->route('classrooms.show', $classroomId)
            ->with('success', 'Announcement "' . $title . '" was deleted successfully.');
    }

    public function togglePin(Announcement $announcement)
    {
        $user = Auth::user();
        if ($announcement->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $announcement->is_pinned = !$announcement->is_pinned;
        $announcement->save();

        $status = $announcement->is_pinned ? 'pinned to the top' : 'unpinned';
        return back()->with('success', "Announcement is now {$status}.");
    }

    public function moveClassroom(Request $request, Announcement $announcement)
    {
        $user = Auth::user();
        if ($announcement->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $teacherClassroomIds = $user->classrooms()->pluck('id')->toArray();

        $request->validate([
            'new_classroom_id' => ['required', 'integer', 'in:' . implode(',', $teacherClassroomIds)],
        ]);

        $newClassroom = Classroom::findOrFail($request->new_classroom_id);
        $oldName = $announcement->classroom->name;

        $announcement->classroom_id = $newClassroom->id;
        $announcement->save();

        return redirect()->route('announcements.show', $announcement->id)
            ->with('success', "Announcement moved from \"{$oldName}\" to \"{$newClassroom->name}\".");
    }

    public function downloadAttachment(AnnouncementAttachment $attachment)
    {
        $user = Auth::user();
        $announcement = $attachment->announcement;
        $classroom = $announcement->classroom;

        // Authorization: must be classroom teacher or enrolled student
        $isTeacher = $user->isTeacher() && $classroom->teacher_id === $user->id;
        $isStudent = $user->isStudent() && $classroom->students()->where('user_id', $user->id)->exists();

        if (!$isTeacher && !$isStudent) {
            abort(403, 'You do not have permission to download this attachment.');
        }

        if (!Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'Attachment file not found on server.');
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }
}
