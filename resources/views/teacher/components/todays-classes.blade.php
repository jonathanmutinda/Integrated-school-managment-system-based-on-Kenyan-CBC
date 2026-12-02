@props(['rows'])

@php
    $cfg = [
        'completed' => ['', 'bg-gray-100 text-gray-500', 'Completed'],
        'upcoming'  => ['bg-blue-50/50', 'bg-blue-100 text-blue-700 border border-blue-200', 'Upcoming'],
        'pending'   => ['', 'bg-gray-50 text-gray-400', 'Scheduled'],
    ];
@endphp

<x-card>
    <x-card-head title="Today's Classes"/>
    <div class="divide-y divide-gray-50">
        @foreach ($rows as $row)
            @php
                [$rowCls, $badgeCls, $label] = $cfg[$row['status']];
                $done = $row['status'] === 'completed';
            @endphp
            <div class="relative flex items-center gap-4 px-5 py-3.5 {{ $rowCls }}">
                @if ($row['status'] === 'upcoming')
                    <div class="absolute left-0 top-2 bottom-2 w-0.5 bg-blue-500 rounded-r"></div>
                @endif
                <span class="text-sm font-mono font-semibold w-11 flex-shrink-0 {{ $done ? 'text-gray-400 line-through' : 'text-gray-900' }}">{{ $row['time'] }}</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <x-subject-dot :subject="$row['subject']"/>
                        <span class="font-semibold text-sm {{ $done ? 'text-gray-400' : 'text-gray-900' }}">{{ $row['subject'] }}</span>
                        <span class="text-xs {{ $done ? 'text-gray-400' : 'text-gray-500' }}">{{ $row['cls'] }}</span>
                    </div>
                    <span class="text-xs text-gray-400 ml-4">{{ $row['room'] }}</span>
                </div>
                <span class="text-xs font-medium px-2 py-0.5 rounded-md flex-shrink-0 {{ $badgeCls }}">{{ $label }}</span>
            </div>
        @endforeach
    </div>
</x-card>
