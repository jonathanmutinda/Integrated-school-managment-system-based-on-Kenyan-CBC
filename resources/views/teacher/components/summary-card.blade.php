@props(['card'])

@php
    $t = [
        'blue'    => ['border-t-blue-500',    'bg-blue-50',    'text-blue-600',    'text-blue-700'],
        'indigo'  => ['border-t-indigo-500',  'bg-indigo-50',  'text-indigo-600',  'text-indigo-700'],
        'violet'  => ['border-t-violet-500',  'bg-violet-50',  'text-violet-600',  'text-violet-700'],
        'amber'   => ['border-t-amber-500',   'bg-amber-50',   'text-amber-600',   'text-amber-700'],
        'emerald' => ['border-t-emerald-500', 'bg-emerald-50', 'text-emerald-600', 'text-emerald-700'],
    ][$card['color']];
@endphp

<a href="{{ route($card['route']) }}" class="block bg-white rounded-xl border border-gray-200 border-t-4 {{ $t[0] }} shadow-sm p-4 hover:shadow-md transition-shadow group">
    <div class="flex items-start justify-between gap-2">
        <div class="flex-1 min-w-0">
            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-2">{{ $card['title'] }}</p>
            <p class="text-2xl xl:text-3xl font-bold font-display {{ $t[3] }} mb-0.5">{{ $card['value'] }}</p>
            <p class="text-xs text-gray-500">{{ $card['sub'] }}</p>
        </div>
        <div class="{{ $t[1] }} p-2.5 rounded-lg flex-shrink-0">
            <span class="{{ $t[2] }}"><x-icon :name="$card['icon']" class="w-5 h-5"/></span>
        </div>
    </div>
</a>
