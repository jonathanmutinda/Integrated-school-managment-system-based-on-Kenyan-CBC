<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'School Management System') }}</title>

    {{-- Bootstrap 5 + AdminLTE 4 come from npm via Vite (no CDN). --}}
    @vite([
        'resources/css/adminlte.css',
        'resources/js/adminlte.js',
        'resources/css/admin-dashboard.css',
        'resources/js/admin-dashboard.js',
    ])

    @stack('styles')
</head>
<body class="elimu-admin">
    <div class="app-shell">
        @include('layouts.partials.sidebar')

        <div class="app-body">
            @include('layouts.partials.navbar')

            <main>
                @yield('content')

                @include('layouts.partials.footer')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
