@props(['items'])

@php
    $color = fn (int $p) => $p >= 82 ? '#0d9488' : ($p >= 75 ? '#0891b2' : '#2563eb');
@endphp

<x-card>
    <x-card-head title="CBC Progress Overview"/>
    <div class="p-5">
        <div class="bg-teal-50 border border-teal-100 rounded-lg px-3 py-2 mb-4 flex items-start gap-2">
            <x-icon name="target" class="w-3.5 h-3.5 text-teal-600 flex-shrink-0 mt-0.5"/>
            <p class="text-xs text-teal-700 font-medium leading-relaxed">
                Competency indicators reflect holistic learner development across CBC strands — not examination scores.
            </p>
        </div>
        <div class="space-y-4">
            @foreach ($items as $c)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-medium text-gray-800">{{ $c['label'] }}</span>
                        <span class="text-sm font-bold" style="color: {{ $color($c['pct']) }}">{{ $c['pct'] }}%</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-700" style="width: {{ $c['pct'] }}%; background-color: {{ $color($c['pct']) }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <a href="{{ route('cbc-progress') }}" class="mt-5 block text-center w-full text-sm font-medium text-teal-600 hover:text-teal-700 border border-teal-200 hover:border-teal-300 hover:bg-teal-50 px-4 py-2.5 rounded-lg transition-colors">
            View CBC Progress →
        </a>
    </div>
</x-card>
