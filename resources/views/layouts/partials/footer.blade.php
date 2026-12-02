@php
    $brand        = config('admin_dashboard.brand');
    $supportEmail = config('admin_dashboard.support_email');
@endphp

<footer>
    <span>© {{ now()->year }} {{ $brand['name'] }}{{ $brand['accent'] }} School Management System</span>

    @if ($supportEmail)
        <span>Need help? <a class="footer-support" href="mailto:{{ $supportEmail }}">Contact support</a></span>
    @endif
</footer>
