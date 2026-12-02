@props(['title'])

<div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-3">
    <h3 class="h6 fw-semibold text-dark mb-0">{{ $title }}</h3>
    {{ $slot }}
</div>
