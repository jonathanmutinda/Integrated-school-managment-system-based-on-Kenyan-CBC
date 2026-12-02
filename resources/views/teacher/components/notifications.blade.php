@props(['items'])

@php
    $cfg = [
        'warning' => ['alert',        'bg-amber-100 text-amber-600'],
        'info'    => ['check-circle', 'bg-blue-100 text-blue-600'],
        'success' => ['check-circle', 'bg-emerald-100 text-emerald-600'],
        'alert'   => ['alert',        'bg-red-100 text-red-600'],
    ];
    $unread = count($items);
@endphp

<x-card>
    <x-card-head title="Notifications">
        <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full leading-none">{{ $unread }}</span>
    </x-card-head>
    <div class="divide-y divide-gray-50">
        @foreach ($items as $n)
            @php [$icon, $iconBg] = $cfg[$n['type']] ?? $cfg['info']; @endphp
            <div class="px-5 py-3 flex items-start gap-3 hover:bg-gray-50/60 transition-colors cursor-pointer {{ ! $n['read'] ? 'bg-blue-50/25' : '' }}">
                <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 {{ $iconBg }}">
                    <x-icon :name="$icon" class="w-4 h-4"/>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm leading-snug {{ $n['read'] ? 'text-gray-600' : 'text-gray-900 font-medium' }}">{{ $n['msg'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $n['time'] }}</p>
                </div>
                @unless ($n['read'])
                    <div class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0 mt-1.5"></div>
                @endunless
            </div>
        @endforeach
    </div>
    <div class="px-5 py-3 border-t border-gray-100">
        <x-view-all label="View All Notifications" :href="route('notifications')"/>
    </div>
</x-card>
