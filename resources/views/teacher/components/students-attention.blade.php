@props(['students'])

@php
    $badge = [
        'warning' => 'bg-amber-50 text-amber-700 border border-amber-200',
        'danger'  => 'bg-red-50 text-red-700 border border-red-200',
    ];
    $avatarBg = ['bg-blue-500', 'bg-violet-500', 'bg-emerald-500', 'bg-orange-500'];
@endphp

<x-card>
    <x-card-head title="Students Requiring Attention">
        <x-view-all :href="route('students')"/>
    </x-card-head>
    <div class="divide-y divide-gray-50">
        @foreach ($students as $i => $s)
            <div class="px-5 py-3 flex items-center gap-3 hover:bg-gray-50/60 transition-colors">
                <div class="w-8 h-8 rounded-full {{ $avatarBg[$i % count($avatarBg)] }} flex items-center justify-center flex-shrink-0 text-white text-[11px] font-semibold">
                    {{ $s['init'] }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-gray-900 truncate">{{ $s['name'] }}</span>
                        <span class="text-xs text-gray-400 hidden sm:inline">{{ $s['cls'] }}</span>
                    </div>
                    <span class="text-xs text-gray-500">{{ $s['area'] }}</span>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium flex-shrink-0 {{ $badge[$s['type']] }}">{{ $s['status'] }}</span>
                <a href="{{ route('students') }}" aria-label="View student" class="flex-shrink-0 p-1.5 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                    <x-icon name="eye" class="w-4 h-4"/>
                </a>
            </div>
        @endforeach
    </div>
    <div class="px-5 py-3 border-t border-gray-100">
        <x-view-all label="View All Students" :href="route('students')"/>
    </div>
</x-card>
