<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PKLoka - Platform PKL Terpercaya')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen flex flex-col overflow-x-hidden">

    <!-- Public Navigation Bar -->
    @include('partials.public-navbar')

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Public Footer -->
    @include('partials.public-footer')

    @auth
        @include('partials.idle-logout-script')
    @endauth
</body>
</html>
