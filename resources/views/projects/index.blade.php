@extends('layouts.app')

@section('title', 'Projects')

@section('content')

    {{-- Page Header --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Projects</h1>
            <p class="mt-1 text-gray-600">Manage your projects and their associated tasks.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
            + New Project
        </a>
    </div>

    {{-- Project Table --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Created At
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($projects as $project)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                {{ $project->id }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="font-medium">{{ $project->name }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                {{ $project->created_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('projects.edit', $project) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>
                                <form action="{{ route('projects.destroy', $project) }}" 
                                    method="post" style="display: inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr> 
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <p class="text-lg font-medium">No projects found...</p>
                                    <p class="mt-1 text-sm">Create your first project ...</p>
                                    <a href="{{ route('projects.create') }}" class="mt-4 inline-block font-medium text-blue-600 hover:text-blue-800">
                                        + Create project
                                    </a>
                                </div>
                            </td>
                        <tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($projects->hasPages())
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @endif

@endsection     
