
@extends('layouts.app')

@section('title', 'Tasks')

@section('content')        

    {{-- Page Header --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Tasks
            </h1>
            <p class="mt-1 text-gray-600">
                Manage and prioritize your tasks..
            </p>
        </div>
        <a href="{{ route('tasks.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">
            + New Task
        </a>
    </div>

    {{-- Project Filter --}}
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="get" action="{{ route('tasks.index') }}">
            <div class="max-w-md">
                <label for="project_id" class="mb-2 block text-sm font-medium text-gray-700">
                    Filter by Project
                </label>
                <select 
                    id="project_id"
                    name="project_id"
                    onchange="this.form.submit()"
                    class="w-full rounded-lg border-gray-300 bg-white px-4 py-2.5 text-gray-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
                    <option value="">All Project</option>
                    @foreach ($projects as $project)
                        <option 
                            value="{{ $project->id }}"
                            @selected($selectedProjectId == $project->id)
                        >
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>


    {{-- Drag and Drop playground --}}
    @if($selectedProjectId)
        <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-blue-800">
        <p class="text-sm"><strong>Tip:</strong>Drag and Drop tasks to change the priority.</p>
        </div>
    @endif


    {{-- Task list --}}
    <div id="task-list" class="max-w-7xl space-y-2">
        @forelse ($tasks as $task)
            <div class="task-item flex items-center gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm transition hover:shadow-md" 
                data-task-id="{{ $task->id }}"
            >
                <span class="drag-handle cursor-grab select-none text-xl text-gray-400 hover:text-gray-600 active:cursor-grabbing" title="Drag to reorder">&#9776;</span>
                <span class="task-priority">#{{ $task->priority }}</span>
                <span class="task-name flex-1 font-medium text-gray-900">{{ $task->name }}</span>
                <span class="hidden rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-600 sm:inline-block">
                    {{ $task->project->name }}
                </span>
                <span class="task-actions flex items-center gap-3">
                    <a href="{{ route('tasks.edit', $task) }}" class="font-medium text-blue-600 transition hover:text-blue-80">
                        Edit
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" 
                        method="post" 
                        class="inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="font-medium text-red-600 transition hover:text-red-800">
                            Delete
                        </button>
                    </form>
                </span>
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                <p class="text-lg font-medium text-gray-700">
                    No tasks found .....
                </p>

                @if ($selectedProjectId)
                    <p class="mt-1 text-sm text-gray-500">
                        This project doesn't have any tasks yet..
                    </p>
                @else
                    <p class="mt-1 text-sm text-gray-500">
                        Create your first task..
                    </p>
                @endif
                <a href="{{ route('tasks.create') }}" class="mt-4 inline-block font-medium text-blue-600 transition hover:text-blue-800">
                    + Create a task
                </a>
            </div>
        @endforelse
    </div>
@endsection

{{-- JavaScript content --}}
@push('scripts')

    {{-- SortableJS --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    {{-- Drag and drop block --}}
    <script>
        const taskList = document.getElementById('task-list');
        const projectSelect = document.getElementById('project_id');

        if(taskList && projectSelect && projectSelect.value != '') {
            new Sortable(taskList, {
                animation: 150,
                handle: '.drag-handle',
                ghostClass: 'sortable-ghost',

                onEnd: async function() {
                    const taskIds = Array.from(
                        taskList.querySelectorAll('.task-item')
                    ).map(item => item.dataset.taskId);
                    console.log(taskIds);

                    const projectId = projectSelect.value;
                    if(!projectId) {
                        return
                    }

                    const response = await fetch(
                        '{{ route('tasks.reorder') }}', 
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                project_id: projectId,
                                task_ids: taskIds
                            })
                        }
                    );

                    if(!response.ok) {
                        alert('Failed to update task reorder.');
                        window.location.reload();
                        return
                    }

                    window.location.reload();
                }
            });
        }
    </script>
    <style>
        .sortable-ghost {
            opacity: 0.4;
        }
    </style>
@endpush