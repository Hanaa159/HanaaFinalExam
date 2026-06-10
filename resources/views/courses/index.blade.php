<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Courses') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid gap-4">
                        @forelse ($courses as $course)
                            <a href="{{ route('courses.show', $course) }}" class="block p-4 border rounded hover:bg-gray-50">
                                <h3 class="font-semibold text-lg">{{ $course->title }}</h3>
                                <p class="text-gray-600 text-sm mt-1">{{ Str::limit($course->description, 120) }}</p>
                                <p class="text-gray-500 text-xs mt-2">Instructor: {{ $course->instructor->name }}</p>
                            </a>
                        @empty
                            <p class="text-gray-500">No courses available.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
