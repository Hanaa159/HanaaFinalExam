<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoursesController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('student')) {
            $courses = $user->enrolledCourses()->with('instructor')->get();
        } elseif ($user->hasRole('instructor')) {
            $courses = Course::where('user_id', $user->id)->with('instructor')->get();
        } else {
            $courses = Course::with('instructor')->get();
        }

        return view('courses.index', compact('courses'));
    }

    public function show(Request $request, Course $course): View
    {
        $user = $request->user();

        if ($user->hasRole('student') && ! $user->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'You are not enrolled in this course.');
        }

        $course->load(['instructor', 'assignments']);

        return view('courses.show', compact('course'));
    }
}
