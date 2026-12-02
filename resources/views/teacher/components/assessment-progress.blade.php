@props(['assessments'])

@php
    $color = fn (int $p) => $p >= 80 ? '#059669' : ($p >= 55 ? '#2563eb' : '#d97706');
    $state = fn (int $p) => $p >= 80
        ? ['Completed',   'bg-emerald-50 text-emerald-700']
        : ($p >= 55 ? ['In Progress', 'bg-blue-50 text-blue-700'] : ['Pending', 'bg-amber-50 text-amber-700']);
@endphp

<x-card>
    <x-card-head title="Assessment Progress"/>
    <div class="p-5 space-y-5">
        @foreach ($assessments as $item)
            @php [$stateLabel, $stateCls] = $state($item['pct']); @endphp
            <div>
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <x-subject-dot :subject="$item['subject']"/>
                        <span class="font-semibold text-sm text-gray-900">{{ $item['subject'] }}</span>
                        <span class="text-gray-300">·</span>
                        <span class="text-xs text-gray-500">{{ $item['cls'] }}</span>
                        <span class="text-gray-300">·</span>
                        <span class="text-xs text-gray-400">{{ $item['name'] }}</span>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md flex-shrink-0 {{ $stateCls }}">{{ $stateLabel }}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-500 mb-1.5">
                    <span>{{ $item['done'] }} / {{ $item['total'] }} students</span>
                    <span class="font-bold text-gray-700">{{ $item['pct'] }}%</span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-700" style="width: {{ $item['pct'] }}%; background-color: {{ $color($item['pct']) }}"></div>
                </div>
                <a href="{{ route('my-assessments') }}" class="mt-2 inline-block text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors">Continue →</a>
            </div>
        @endforeach
    </div>
</x-card>
