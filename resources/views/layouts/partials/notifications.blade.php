{{-- Notification popover. Expects $notifications = ['count' => int, 'items' => [['icon','tone','text'], ...]] --}}
<div class="ed-popover notifications" id="popover-notifications" role="region" aria-label="Notifications" hidden>
    <strong>Notifications</strong>

    @forelse ($notifications['items'] as $notification)
        <p>
            <span class="notice-icon {{ $notification['tone'] === 'green' ? 'green' : '' }}"><x-icon :name="$notification['icon']" :size="16" /></span>
            {{ $notification['text'] }}
        </p>
    @empty
        <p class="notif-empty">You're all caught up.</p>
    @endforelse

    <a class="notif-all" href="{{ \App\Support\AdminUi::url('admin.notifications.index') }}">View all notifications</a>
</div>
