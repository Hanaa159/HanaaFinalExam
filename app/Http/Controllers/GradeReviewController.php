<?php

namespace App\Http\Controllers;

use App\Models\GradeReviewRequest;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeReviewController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (! $user->hasRole('instructor') && ! $user->hasRole('course_admin')) {
            abort(403, 'Unauthorized.');
        }

        $gradeReviewRequests = GradeReviewRequest::whereHas('submission.assignment.course', function ($query) use ($user) {
            if ($user->hasRole('instructor') && ! $user->hasRole('course_admin')) {
                $query->where('user_id', $user->id);
            }
        })
            ->with(['submission.user', 'submission.assignment.course'])
            ->latest()
            ->get();

        return view('grade-reviews.index', compact('gradeReviewRequests'));
    }

    public function store(Request $request, Submission $submission): RedirectResponse
    {
        if ($submission->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized.');
        }

        if ($submission->gradeReviewRequest()->exists()) {
            return redirect()
                ->route('submissions.index')
                ->with('status', 'A grade review request already exists for this submission.');
        }

        GradeReviewRequest::create([
            'submission_id' => $submission->id,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return redirect()
            ->route('submissions.index')
            ->with('status', 'Grade review request submitted.');
    }

    public function update(Request $request, GradeReviewRequest $gradeReviewRequest): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasRole('instructor') && ! $user->hasRole('course_admin')) {
            abort(403, 'Unauthorized.');
        }

        $courseInstructorId = $gradeReviewRequest->submission->assignment->course->user_id;

        if ($user->hasRole('instructor') && ! $user->hasRole('course_admin') && $courseInstructorId !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $gradeReviewRequest->update([
            'status' => 'completed',
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('instructor.submissions')
            ->with('status', 'Grade review marked as completed.');
    }
}
