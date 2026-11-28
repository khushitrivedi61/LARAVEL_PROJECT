<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }
        return redirect()->route('student.dashboard');
    }

    public function teacherDashboard()
    {
        $teacher = Auth::user();

        // Total classrooms
        $classrooms = $teacher->classrooms()->withCount(['students', 'announcements'])->get();
        $totalClassrooms = $classrooms->count();

        // Total enrolled unique students
        $totalStudents = $teacher->classrooms()
            ->with('students')
            ->get()
            ->pluck('students')
            ->flatten()
            ->unique('id')
            ->count();

        // Total announcements
        $totalAnnouncements = $teacher->announcements()->count();

        // Upcoming deadlines
        $upcomingDeadlines = $teacher->announcements()
            ->whereNotNull('due_date')
            ->where('due_date', '>=', Carbon::now())
            ->with(['classroom', 'category'])
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // Recent announcements
        $recentAnnouncements = $teacher->announcements()
            ->with(['classroom', 'category', 'attachments'])
            ->withCount(['reads', 'comments'])
            ->latest('publication_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Recent notifications
        $recentNotifications = $teacher->notifications()->take(5)->get();

        return view('dashboard.teacher', compact(
            'classrooms',
            'totalClassrooms',
            'totalStudents',
            'totalAnnouncements',
            'upcomingDeadlines',
            'recentAnnouncements',
            'recentNotifications'
        ));
    }

    public function studentDashboard()
    {
        $student = Auth::user();

        // Joined classrooms
        $joinedClassrooms = $student->joinedClassrooms()->with('teacher')->withCount('announcements')->get();
        $classroomIds = $joinedClassrooms->pluck('id')->toArray();

        // Total announcements
        $totalAnnouncements = Announcement::whereIn('classroom_id', $classroomIds)->count();

        // Read announcement IDs
        $readIds = $student->announcementReads()->pluck('announcement_id')->toArray();
        $unreadCount = Announcement::whereIn('classroom_id', $classroomIds)
            ->whereNotIn('id', $readIds)
            ->count();

        // Upcoming deadlines
        $upcomingDeadlines = Announcement::whereIn('classroom_id', $classroomIds)
            ->whereNotNull('due_date')
            ->where('due_date', '>=', Carbon::now())
            ->with(['classroom', 'category'])
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // Recent announcements
        $recentAnnouncements = Announcement::whereIn('classroom_id', $classroomIds)
            ->with(['classroom.teacher', 'category', 'attachments'])
            ->pinnedFirst()
            ->take(5)
            ->get();

        // Calendar preview (upcoming 5 events)
        $calendarPreview = Announcement::whereIn('classroom_id', $classroomIds)
            ->whereNotNull('due_date')
            ->with(['classroom', 'category'])
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // Recent notifications
        $recentNotifications = $student->notifications()->take(5)->get();

        return view('dashboard.student', compact(
            'joinedClassrooms',
            'totalAnnouncements',
            'unreadCount',
            'upcomingDeadlines',
            'recentAnnouncements',
            'calendarPreview',
            'recentNotifications',
            'readIds'
        ));
    }
}
