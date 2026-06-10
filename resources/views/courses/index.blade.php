<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Courses') }}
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
                    <div class="grid gap-4">
                        @forelse ($courses as $course)
                            <div class="p-4 border rounded">
                                <a href="{{ route('courses.show', $course) }}" class="block hover:bg-gray-50 -m-2 p-2 rounded">
                                    <h3 class="font-semibold text-lg">{{ $course->title }}</h3>
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($course->description, 120) }}</p>
                                    <p class="text-gray-500 text-xs mt-2">Instructor: {{ $course->instructor->name }}</p>
                                </a>

                                @if (Auth::user()->hasPermission('enroll_course') && ! Auth::user()->enrolledCourses->contains($course->id))
                                    <form method="POST" action="{{ route('courses.enroll', $course) }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                            Enroll
                                        </button>
                                    </form>
                                @elseif (Auth::user()->enrolledCourses->contains($course->id))
                                    <span class="text-green-600 text-sm font-medium">✓ Enrolled</span>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500">No courses available.</p>
                        @endforelse
                    </div>

                    @if (Auth::user()->hasPermission('upload_content'))
                        <div class="mt-8 border-t pt-6">
                            <h3 class="font-semibold text-lg mb-4">Create New Course</h3>
                            <form method="POST" action="{{ route('courses.store') }}">
                                @csrf
                                <div class="mb-3">
                                    <x-input-label for="title" :value="__('Title')" />
                                    <x-text-input id="title" name="title" class="block mt-1 w-full" required />
                                </div>
                                <div class="mb-3">
                                    <x-input-label for="description" :value="__('Description')" />
                                    <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" rows="3" required></textarea>
                                </div>
                                <x-primary-button>{{ __('Create Course') }}</x-primary-button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
