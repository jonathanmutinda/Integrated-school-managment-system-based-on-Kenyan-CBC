@props(['label' => 'View All', 'href' => '#'])

<a href="{{ $href }}" class="small fw-semibold text-primary text-decoration-none d-inline-flex align-items-center gap-1">
    {{ $label }}
    <x-icon name="chev-right" style="width:14px;height:14px;"/>
</a>
