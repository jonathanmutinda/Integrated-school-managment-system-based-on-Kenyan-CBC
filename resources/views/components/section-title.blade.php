@props(['title', 'subtitle' => null, 'action' => null, 'href' => '#', 'sample' => false])

<div class="section-title">
    <div>
        <h2>{{ $title }}@if ($sample)<span class="sample-tag">Sample</span>@endif</h2>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
    @if ($action)
        <a class="text-button" href="{{ $href }}">{{ $action }} <x-icon name="arrow" :size="16" /></a>
    @endif
</div>
