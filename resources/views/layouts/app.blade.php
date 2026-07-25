<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Task Manager')
    </title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">

    @unless (View::hasSection('hide-navigation'))
        {{-- Navigation --}}
        <nav class="border-b bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <a href="{{ route('projects.index') }}" class="text-xl font-bold text-gray-900">
                    Task Manager
                </a>

                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="font-medium text-gray-600 transition hover:text-blue-600">
                        Home
                    </a>
                    <a href="{{ route('tasks.index') }}" class="font-medium text-gray-600 transition hover:text-blue-600">
                        Tasks
                    </a>
                    <a href="{{ route('projects.index') }}" class="font-medium text-gray-600 transition hover:text-blue-600">
                        Projects
                    </a>
                </div>
            </div>
        </nav>
    @endunless

    {{-- Main content --}}
    <main class="mx-auto max-w-7xl px-6 py-8">
        {{-- success message --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- validation errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Page content --}}
        @yield('content')
    </main>

    {{-- JavaScript content --}}
    @stack('scripts')
</body>
</html>