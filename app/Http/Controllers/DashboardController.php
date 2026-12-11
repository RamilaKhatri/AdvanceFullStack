<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the role-aware dashboard overview.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $courseQuery = Course::query();

        if (! $isAdmin) {
            $courseQuery->where('user_id', $user->id);
        }

        $stats = [
            'students' => Student::count(),
            'courses' => (clone $courseQuery)->count(),
            'activeCourses' => (clone $courseQuery)->where('is_active', true)->count(),
            'users' => $isAdmin ? User::count() : null,
        ];

        $recentCourses = (clone $courseQuery)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('isAdmin', 'stats', 'recentCourses'));
    }
}
