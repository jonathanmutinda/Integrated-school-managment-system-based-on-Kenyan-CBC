<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Teacher Dashboard') | {{ config('app.name') }}</title>

    @vite([
        'resources/css/teacher-dashboard.css',
        'resources/js/teacher-dashboard.js',
    ])

    @stack('styles')
</head>

<body>

    @include('teacher.layouts.icons')

    <div class="td-app">

        <div class="td-overlay" id="tdOverlay"></div>

        @include('teacher.layouts.sidebar')

        <div class="td-content">

            @include('teacher.layouts.navbar')

            <main class="td-main">
                <div class="td-container">
                    @yield('content')
                </div>
            </main>

        </div>

    </div>

    @stack('scripts')

</body>
</html>