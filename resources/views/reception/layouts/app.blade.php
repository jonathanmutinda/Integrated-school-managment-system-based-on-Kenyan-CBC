<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Reception Dashboard') · {{ config('app.name', 'School Management System') }}</title>

    {{-- Reuse the existing AdminLTE and Bootstrap assets --}}
    @vite([
        'resources/css/adminlte.css',
        'resources/js/adminlte.js',
    ])

    {{-- Receptionist-specific styling --}}
    <link rel="stylesheet" href="{{ asset('css/reception.css') }}">

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary reception">

    <div class="app-wrapper">

        @include('reception.layouts.partials.header')

        @include('reception.layouts.partials.sidebar')

        <main class="app-main">
            <div class="app-content pt-4">
                <div class="container-fluid">

                    @include('reception.layouts.partials.flash')

                    @yield('content')

                </div>
            </div>
        </main>

        @include('reception.layouts.partials.footer')

    </div>

    @stack('scripts')

</body>
</html>
