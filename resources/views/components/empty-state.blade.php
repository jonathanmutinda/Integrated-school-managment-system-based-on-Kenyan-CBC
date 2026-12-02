@props(['title' => 'Nothing to show yet', 'text' => null, 'icon' => 'alert'])

<div {{ $attributes->class(['empty-state']) }}>
    <span class="empty-icon"><x-icon :name="$icon" :size="18" /></span>
    <strong>{{ $title }}</strong>
    @if ($text)
        <p>{{ $text }}</p>
    @endif
</div>
