<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Accountant Dashboard') · {{ $school['name'] ?? config('app.name') }}</title>

    {{-- Fonts, Bootstrap Icons, AdminLTE 4 (Bootstrap 5). Swap the CDN links for your
         own local AdminLTE assets if the rest of the app serves them from /public. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/css/adminlte.min.css">

    {{-- Accountant theme overrides (public/css/accountant.css) --}}
    <link rel="stylesheet" href="{{ asset('css/accountant.css') }}">
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg accountant-app">
<div class="app-wrapper">

    @include('accountant.layouts.partials.navbar')
    @include('accountant.layouts.partials.sidebar')

    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between">
        <span>{{ $school['name'] ?? config('app.name') }} School Management System</span>
        <span>Finance Module{{ !empty($isSampleData) ? ' · Sample data for demonstration' : '' }}</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/js/adminlte.min.js"></script>
<script>
    // AdminLTE sidebar scrollbar (standard AdminLTE 4 boilerplate)
    document.addEventListener('DOMContentLoaded', function () {
        const wrapper = document.querySelector('.sidebar-wrapper');
        if (wrapper && window.OverlayScrollbarsGlobal?.OverlayScrollbars) {
            OverlayScrollbarsGlobal.OverlayScrollbars(wrapper, {
                scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true },
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
