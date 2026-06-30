<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'App') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
     <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar && overlay) {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    }

    function toggleUserMenu() {
        const menu = document.getElementById('user-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('user-menu');
        if (!menu) return;

        const button = event.target.closest('[data-dropdown-toggle]');
        if (!button && !menu.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    // Close dropdown on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const menu = document.getElementById('user-menu');
            if (menu) {
                menu.classList.add('hidden');
            }
        }
    });

    function dismissAlert(id) {
        const alert = document.getElementById(id);
        if (!alert) return;
        alert.style.transition = 'opacity 0.3s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
    }
</script>

</head>
<body class="h-full bg-gray-50">

    <!-- Mobile sidebar overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-gray-900/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar Partial -->
    @include('partials.sidebar')

    <!-- Main Content -->
    <div class="lg:pl-72 flex flex-col min-h-screen">

        <!-- Navbar Partial -->
        @include('partials.navbar')

        <!-- Page Content -->
        <main class="flex-1 py-8">
            <div class="px-4 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 py-4 px-4 sm:px-6 lg:px-8">
            <p class="text-xs text-gray-400 text-center">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
