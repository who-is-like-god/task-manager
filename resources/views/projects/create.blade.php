@extends('layouts.app')

@section('title', 'Create Task')

@section('content')

    <div class="mx-auto max-w-2xl">
        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                Create Project
            </h1>
            <p class="mt-1 text-gray-600">
                Create a new project.
            </p>
        </div>

        {{-- Project form --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <form action="{{ route('projects.store') }}" method="post">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                        Project Name
                    </label>
                    <input type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus-ring-blue-200"
                    >
                </div>

                <div class="flex items-center justify-end gap3 border-t border-gray-100 pt-6">
                    <a href="{{ route('projects.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 transition hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">
                        Create Project
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection