<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Grade Review Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Student</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Assignment</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Course</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Requested At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($gradeReviewRequests as $request)
                                <tr>
                                    <td class="px-4 py-2">{{ $request->submission->user->name }}</td>
                                    <td class="px-4 py-2">{{ $request->submission->assignment->title }}</td>
                                    <td class="px-4 py-2">{{ $request->submission->assignment->course->title }}</td>
                                    <td class="px-4 py-2">{{ $request->status }}</td>
                                    <td class="px-4 py-2">{{ $request->requested_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">No grade review requests.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
