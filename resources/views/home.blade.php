
@extends('layouts.app')

@section('title', 'Home')

@section('hide-navigation')
@endsection

@section('content')
    {{-- Welcome Section --}}
    <div class="py-12 text-center sm:py-16">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
            Welcome to Task Manager
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-gray-600">
            Manage your projects and organize your tasks <br> 
            with simple drag and drop priority management.
        </p>
    </div>

    {{-- Navigation Cards --}}
    <div class="mx-auto grid max-w-4xl gap-6 md:grid-cols-2">
        {{-- Project Card --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm transition duration-300 hover:translate-y-1 hover:shadow-lg">

            <h2 class="text-2xl font-bold text-gray-900">
                Projects
            </h2>

            <p class="mt-3 min-h-14 leading-7 text-gray-600">
                Create, manage and organize your projects.
            </p>

            <div class="mt-8">
                <a href="{{ route('projects.index') }}" 
                    class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                   [ View Projects ] 
                </a>
            </div>
        </div>

        {{-- Task Card --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm transition duration-300 hover:translate-y-1 hover:shadow-lg">

            <h2 class="text-2xl font-bold text-gray-900">
                Tasks
            </h2>

            <p class="mt-3 min-h-14 leading-7 text-gray-600">
                Create, manage tasks within your projects.
            </p>

            <div class="mt-8">
                <a href="{{ route('tasks.index') }}" 
                    class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                   [ View Tasks ] 
                </a>
            </div>
        </div>
    </div>
@endsection