<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('calendar.index', compact('categories'));
    }

    public function events(Request $request)
    {
        $user = Auth::user();

        if ($user->isTeacher()) {
            $classroomIds = $user->classrooms()->pluck('id')->toArray();
        } else {
            $classroomIds = $user->joinedClassrooms()->pluck('classroom_id')->toArray();
        }

        // Get announcements with due_date
        $announcements = Announcement::whereIn('classroom_id', $classroomIds)
            ->whereNotNull('due_date')
            ->with(['classroom', 'category'])
            ->get();

        $events = $announcements->map(function ($announcement) {
            $categoryColor = $announcement->category?->color ?? '#d97706';
            $categoryName = $announcement->category?->name ?? 'General';

            return [
                'id' => $announcement->id,
                'title' => '[' . $announcement->classroom->name . '] ' . $announcement->title,
                'start' => $announcement->due_date->toIso8601String(),
                'url' => route('announcements.show', $announcement->id),
                'backgroundColor' => $categoryColor,
                'borderColor' => $categoryColor,
                'extendedProps' => [
                    'classroom' => $announcement->classroom->name,
                    'category' => $categoryName,
                    'is_pinned' => $announcement->is_pinned,
                ],
            ];
        });

        return response()->json($events);
    }
}
