<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $course->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <p class="text-gray-700">{{ $course->description }}</p>
                    <p class="text-gray-500 text-sm mt-2">Instructor: {{ $course->instructor->name }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="font-semibold text-lg mb-4">Assignments</h3>

                    @forelse ($course->assignments as $assignment)
                        <div class="border rounded p-4 mb-4">
                            <h4 class="font-medium">{{ $assignment->title }}</h4>
                            <p class="text-gray-600 text-sm mt-1">{{ $assignment->description }}</p>

                            @if (Auth::user()->hasPermission('submit_assignment'))
                                <form method="POST" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data" class="mt-3">
                                    @csrf
                                    <input type="file" name="file" required class="text-sm">
                                    <button type="submit" class="ml-2 inline-flex items-center px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                        Submit Assignment
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500">No assignments yet.</p>
                    @endforelse

                    @if (Auth::user()->hasPermission('upload_content'))
                        <hr class="my-6">
                        <h4 class="font-medium mb-3">Add Assignment</h4>
                        <form method="POST" action="{{ route('assignments.store', $course) }}">
                            @csrf
                            <div class="mb-3">
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" name="title" class="block mt-1 w-full" required />
                            </div>
                            <div class="mb-3">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" rows="3" required></textarea>
                            </div>
                            <x-primary-button>{{ __('Create Assignment') }}</x-primary-button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
