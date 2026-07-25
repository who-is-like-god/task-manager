@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

    <div class="mx-auto max-w-2xl">
        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                Edit Task
            </h1>
            <p class="mt-1 text-gray-600">
                Update the task details or move it to another project.
            </p>
        </div>
        
        {{-- Edit Task Form --}}
        <div class="rounded-vl border border-gray-200 bg-white p-6 shadow-sm">
            <form action="{{ route('tasks.update', $task) }}" method="post">
                @csrf
                @method('PUT')

                <div>
                    <label for="project_id" class="mb-2 block text-sm font-medium text-gray-700">
                        Project
                    </label>
                    <select 
                        id="project_id"
                        name="project_id" 
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus-ring-blue-200"
                    >
                        <option value="">Select a project..</option>
                        @foreach ($projects as $project)
                            <option 
                                value="{{ $project->id }}"
                                @selected(old('project_id', $task->project_id) == $project->id)
                            >
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                        Task Name
                    </label>
                    <input type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name', $task->name) }}" 
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus-ring-blue-200"
                    >
                </div>

                <div class="flex items-center justify-end gap3 border-t border-gray-100 pt-6">
                    <a href="{{ route('tasks.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 transition hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">
                        Update Task
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
    