<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        // Listen for SweetAlert events from Livewire
        document.addEventListener('livewire:init', () => {
            Livewire.on('swal:success', (data) => {
                Swal.fire({
                    title: data[0].title,
                    text: data[0].text,
                    icon: data[0].icon,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3b82f6',
                    timer: 3000,
                    timerProgressBar: true
                });
            });
        });
    </script>
    @livewireStyles
</head>
<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white transform -translate-x-full md:translate-x-0 transition duration-300 z-50">

        <div class="p-6 text-2xl font-bold border-b border-gray-700">
            🚀 Admin Panel
        </div>

        <nav class="mt-6 space-y-2 px-4">
            <a href="#" class="block py-2 px-4 rounded-lg hover:bg-gray-700">🏠 Dashboard</a>
            <a href="/user" class="block py-2 px-4 rounded-lg hover:bg-gray-700">👤 Users</a>
            <a href="/position" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Position</a>
            <a href="/employee" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Employee</a>
            <a href="/payroll" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Payroll</a>
            <a href="/admin/attendance" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Attendance</a>
            <a href="/profile" class="block py-2 px-4 rounded-lg hover:bg-gray-700">⚙️ Profile Settings</a>
            <a href="/logout" class="block py-2 px-4 rounded-lg hover:bg-gray-700 text-red-500"> Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64">

        <!-- Navbar -->
        <header class="bg-white shadow p-4 flex items-center justify-between">
            <button onclick="toggleSidebar()" class="md:hidden text-gray-700">
                ☰
            </button>

            <h1 class="text-xl font-semibold">Dashboard</h1>

            <div class="flex items-center space-x-4">
                <a href="/profile" class="flex items-center space-x-2 group">
                    <span class="text-gray-600 group-hover:text-gray-900 transition">Hi, {{Auth::user()->name}}</span>
                    @if (Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-sm">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                    @endif
                </a>
            </div>
        </header>


        <!-- Content -->
        <main class="p-6 overflow-y-auto">

            

          
            @yield('content')

        </main>
    </div>

</div>
@livewireScripts
</body>
</html>