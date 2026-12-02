@extends('layouts.adminlte')

@section('title', 'Attendance')

@section('content')
    <x-module-header title="Attendance" description="Record attendance for classes on your authorised teaching timetable."/>
    <x-module-stats :stats="[['Selected class', 'Form 2A'], ['Learners', '38'], ['Attendance today', '94.7%']]"/>

    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf
        <x-card>
            <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm font-display">Mathematics · Form 2A</h3>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $today }} · Period 2</p>
                </div>
                <select class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-blue-400">
                    <option>Form 2A · Mathematics</option>
                </select>
            </div>

            <div class="divide-y divide-gray-50">
                @foreach ($learners as $id => $name)
                    @php $current = old("attendance.$id", 'Present'); @endphp
                    <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center gap-3">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900">{{ $name }}</p>
                            <p class="text-xs text-gray-400">{{ $id }}</p>
                        </div>
                        <div class="flex gap-1.5">
                            @foreach (['Present', 'Late', 'Absent'] as $option)
                                <label class="cursor-pointer">
                                    <input type="radio" class="peer sr-only" name="attendance[{{ $id }}]" value="{{ $option }}" @checked($current === $option)>
                                    <span class="block rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-600 transition-colors hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <x-flash/>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition-colors">Save Attendance</button>
            </div>
        </x-card>
    </form>
@endsection
