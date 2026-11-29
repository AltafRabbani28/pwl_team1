<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - PKLoka</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50/60 text-slate-800 antialiased min-h-screen flex overflow-x-clip">

    <!-- Modular Sidebar Component -->
    @include('partials.sidebar')

    <!-- Main Container -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen lg:pl-64">

        <!-- Modular Topbar Component -->
        @include('partials.topbar')

        <!-- Main Body Area -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">
            <div class="max-w-7xl mx-auto">
                <!-- Flash Notification Component -->
                @include('partials.flash')

                <!-- Page Injected Content -->
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
    @auth
        @include('partials.idle-logout-script')
    @endauth
    @stack('scripts')
</body>
</html>
