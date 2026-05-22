<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6">
            <div class="text-lg font-semibold">Payroll App</div>
            <div class="flex items-center gap-4 text-sm text-gray-600">
                <a href="/profile" class="flex items-center gap-2 group">
                    @if (Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="w-8 h-8 rounded-full object-cover border border-gray-200 shadow-sm">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <span class="group-hover:text-gray-900 transition">Halo, {{ Auth::user()->name }}</span>
                </a>
                <a href="/profile" class="rounded-md border border-gray-300 px-4 py-2 text-gray-750 hover:bg-gray-50 font-medium">Profil</a>
                <a href="/attendance" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 font-medium">Kehadiran</a>
                <a href="/logout" class="rounded-md border border-red-500 px-4 py-2 text-red-600 hover:bg-red-50 font-medium">Logout</a>
            </div>

        </div>
    </nav>

    <main class="mx-auto max-w-7xl p-6">
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
