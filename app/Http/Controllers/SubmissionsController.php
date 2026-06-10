<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubmissionsController extends Controller
{
    public function index(Request $request): View
    {
        $submissions = Submission::where('user_id', $request->user()->id)
            ->with(['assignment.course', 'gradeReviewRequest'])
            ->latest()
            ->get();

        return view('submissions.index', compact('submissions'));
    }

    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $path = $validated['file']->store('submissions', 'local');

        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $request->user()->id,
            'file_path' => $path,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('submissions.index')
            ->with('status', 'Submission uploaded successfully.');
    }

    public function instructorIndex(Request $request): View
    {
        $user = $request->user();

        if (! $user->hasRole('instructor') && ! $user->hasRole('course_admin')) {
            abort(403, 'Unauthorized.');
        }

        $submissions = Submission::whereHas('assignment.course', function ($query) use ($user) {
            if ($user->hasRole('instructor') && ! $user->hasRole('course_admin')) {
                $query->where('user_id', $user->id);
            }
        })
            ->with(['user', 'assignment.course', 'gradeReviewRequest'])
            ->latest()
            ->get();

        return view('instructor.submissions', compact('submissions'));
    }
}
