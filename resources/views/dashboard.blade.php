<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-4">{{ __("You're logged in!") }}</p>
                    <ul class="list-disc list-inside space-y-2">
                        <li><a href="{{ route('courses.index') }}" class="text-indigo-600 hover:underline">Browse Courses</a></li>
                        <li><a href="{{ route('submissions.index') }}" class="text-indigo-600 hover:underline">My Submissions</a></li>
                        @if (Auth::user()->hasRole('instructor') || Auth::user()->hasRole('course_admin'))
                            <li><a href="{{ route('instructor.submissions') }}" class="text-indigo-600 hover:underline">Instructor Submissions</a></li>
                            <li><a href="{{ route('grade-reviews.index') }}" class="text-indigo-600 hover:underline">Grade Review Requests</a></li>
                        @endif
                        @if (Auth::user()->isAdmin())
                            <li><a href="{{ route('admin.assign-role') }}" class="text-indigo-600 hover:underline">Assign Roles</a></li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
