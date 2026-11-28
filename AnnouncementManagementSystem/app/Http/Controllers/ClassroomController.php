<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isTeacher()) {
            $classrooms = $user->classrooms()
                ->withCount(['students', 'announcements'])
                ->latest()
                ->paginate(9);
            return view('classrooms.teacher_index', compact('classrooms'));
        } else {
            $classrooms = $user->joinedClassrooms()
                ->with('teacher')
                ->withCount('announcements')
                ->latest('classroom_user.created_at')
                ->paginate(9);
            return view('classrooms.student_index', compact('classrooms'));
        }
    }

    public function create()
    {
        $colors = ['#d97706', '#f59e0b', '#059669', '#7c3aed', '#dc2626', '#0891b2', '#475569'];
        return view('classrooms.create', compact('colors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'theme_color' => ['nullable', 'string', 'regex:/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/'],
        ]);

        $code = Classroom::generateUniqueCode();

        $classroom = Auth::user()->classrooms()->create([
            'name' => $validated['name'],
            'subject' => $validated['subject'],
            'section' => $validated['section'] ?? null,
            'description' => $validated['description'] ?? null,
            'code' => $code,
            'theme_color' => $validated['theme_color'] ?? '#2563eb',
        ]);

        return redirect()->route('classrooms.show', $classroom->id)
            ->with('success', 'Classroom "' . $classroom->name . '" created successfully! Joining Code: ' . $classroom->code);
    }

    public function show(Classroom $classroom)
    {
        $user = Auth::user();

        // Authorization check
        if ($user->isTeacher() && $classroom->teacher_id !== $user->id) {
            abort(403, 'You do not have permission to access this classroom.');
        }

        if ($user->isStudent() && !$classroom->students()->where('user_id', $user->id)->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        $classroom->load(['teacher', 'students']);

        $announcements = $classroom->announcements()
            ->with(['category', 'user', 'attachments'])
            ->withCount(['reads', 'comments'])
            ->pinnedFirst()
            ->paginate(10);

        return view('classrooms.show', compact('classroom', 'announcements'));
    }

    public function edit(Classroom $classroom)
    {
        if ($classroom->teacher_id !== Auth::id()) {
            abort(403, 'Only the classroom owner can edit this classroom.');
        }

        $colors = ['#d97706', '#f59e0b', '#059669', '#7c3aed', '#dc2626', '#0891b2', '#475569'];
        return view('classrooms.edit', compact('classroom', 'colors'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        if ($classroom->teacher_id !== Auth::id()) {
            abort(403, 'Only the classroom owner can edit this classroom.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'theme_color' => ['nullable', 'string', 'regex:/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/'],
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.show', $classroom->id)
            ->with('success', 'Classroom details updated successfully.');
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->teacher_id !== Auth::id()) {
            abort(403, 'Only the classroom owner can delete this classroom.');
        }

        $name = $classroom->name;
        $classroom->delete();

        return redirect()->route('classrooms.index')
            ->with('success', 'Classroom "' . $name . '" and all its announcements were deleted.');
    }

    // Student Join Classroom
    public function joinForm()
    {
        return view('classrooms.join');
    }

    public function join(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'trim', 'max:10'],
        ]);

        $code = strtoupper(trim($request->code));
        $classroom = Classroom::where('code', $code)->first();

        if (!$classroom) {
            return back()->withErrors(['code' => 'Invalid classroom code. Please verify the code and try again.'])->withInput();
        }

        $user = Auth::user();

        if ($classroom->teacher_id === $user->id) {
            return back()->withErrors(['code' => 'You are the teacher of this classroom. You cannot join as a student.'])->withInput();
        }

        if ($classroom->students()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['code' => 'You have already joined this classroom.'])->withInput();
        }

        $classroom->students()->attach($user->id, ['joined_at' => now()]);

        return redirect()->route('classrooms.show', $classroom->id)
            ->with('success', 'Successfully joined classroom "' . $classroom->name . '"!');
    }

    // Student Leave Classroom
    public function leave(Classroom $classroom)
    {
        $user = Auth::user();

        if (!$classroom->students()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You are not enrolled in this classroom.');
        }

        $classroom->students()->detach($user->id);

        return redirect()->route('classrooms.index')
            ->with('success', 'You have left "' . $classroom->name . '".');
    }

    // View enrolled students
    public function enrolledStudents(Classroom $classroom)
    {
        $user = Auth::user();
        if ($classroom->teacher_id !== $user->id) {
            abort(403, 'Only the classroom teacher can access the roster.');
        }

        $students = $classroom->students()->latest('classroom_user.joined_at')->paginate(20);
        return view('classrooms.students', compact('classroom', 'students'));
    }
}
