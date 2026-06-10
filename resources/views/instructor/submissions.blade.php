<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Instructor Submissions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Student</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Assignment</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Course</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Submission Status</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Grade Review</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($submissions as $submission)
                                <tr>
                                    <td class="px-4 py-2">{{ $submission->user->name }}</td>
                                    <td class="px-4 py-2">{{ $submission->assignment->title }}</td>
                                    <td class="px-4 py-2">{{ $submission->assignment->course->title }}</td>
                                    <td class="px-4 py-2">{{ $submission->status }}</td>
                                    <td class="px-4 py-2">
                                        {{ $submission->gradeReviewRequest?->status ?? 'None' }}
                                    </td>
                                    <td class="px-4 py-2">
                                        @if ($submission->gradeReviewRequest && $submission->gradeReviewRequest->status === 'pending')
                                            <form method="POST" action="{{ route('grade-reviews.update', $submission->gradeReviewRequest) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                                    Mark as Reviewed
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">No submissions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
