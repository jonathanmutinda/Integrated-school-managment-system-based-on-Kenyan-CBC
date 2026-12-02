@props(['classes'])

@php
    $status = [
        'completed' => ['bg-gray-100 text-gray-500', 'Completed'],
        'upcoming'  => ['bg-blue-50 text-blue-700 border border-blue-200', 'Upcoming'],
        'pending'   => ['bg-gray-50 text-gray-400', 'Scheduled'],
    ];
    $headers = ['Class', 'Subject', 'Students', 'Next Lesson', 'Status', ''];
    $headerClass = [2 => 'hidden sm:table-cell', 3 => 'hidden md:table-cell', 5 => 'w-16'];
@endphp

<x-card>
    <x-card-head title="My Classes">
        <x-view-all label="View All Classes" :href="route('classes')"/>
    </x-card-head>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50/70 border-b border-gray-100">
                    @foreach ($headers as $i => $h)
                        <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-2.5 {{ $headerClass[$i] ?? '' }}">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($classes as $row)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3"><span class="font-semibold text-gray-900 text-sm">{{ $row['cls'] }}</span></td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <x-subject-dot :subject="$row['subject']"/>
                                <span class="text-sm text-gray-700">{{ $row['subject'] }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 hidden sm:table-cell"><span class="text-sm text-gray-600">{{ $row['students'] }}</span></td>
                        <td class="px-5 py-3 hidden md:table-cell"><span class="text-sm text-gray-600 font-mono text-[13px] whitespace-pre">{{ $row['next'] }}</span></td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $status[$row['status']][0] }}">{{ $status[$row['status']][1] }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('classes') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 rounded-lg transition-colors whitespace-nowrap">Open</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>
