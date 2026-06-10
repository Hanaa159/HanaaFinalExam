<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoursesController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('instructor') && ! $user->hasRole('course_admin')) {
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        Course::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('courses.index')
            ->with('status', 'Course created successfully.');
    }

    public function enroll(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();

        if ($user->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            return redirect()->route('courses.index')
                ->with('status', 'Already enrolled in this course.');
        }

        $user->enrolledCourses()->attach($course->id);

        return redirect()->route('courses.index')
            ->with('status', 'Successfully enrolled in course.');
    }
}
