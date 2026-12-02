@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')
@section('page-title', 'Teacher Dashboard')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 font-display">
                Good {{ $timeOfDay }}, {{ $teacher['greeting'] }} 👋
            </h2>
            <div class="flex items-center gap-1.5 mt-1 text-sm">
                <span class="font-medium text-gray-700">{{ $school['name'] }}</span>
                <span class="text-gray-300">•</span>
                <span class="text-gray-500">{{ $school['term'] }}</span>
            </div>
        </div>
        <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-600 self-start shadow-sm">
            <x-icon name="cal" class="w-4 h-4 text-blue-600"/>
            <span class="font-medium">{{ $today }}</span>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-3">
        @foreach ($summary as $card)
            <x-dashboard.summary-card :card="$card"/>
        @endforeach
    </div>

    <x-dashboard.quick-actions :actions="$quickActions"/>

    <div class="grid grid-cols-1 lg:grid-cols-[3fr_2fr] gap-4">
        <x-dashboard.my-classes :classes="$classes"/>
        <x-dashboard.assessment-progress :assessments="$assessments"/>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[3fr_2fr] gap-4">
        <x-dashboard.students-attention :students="$students"/>
        <x-dashboard.cbc-progress :items="$cbc"/>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pb-6">
        <x-dashboard.todays-classes :rows="$timetable"/>
        <x-dashboard.notifications :items="$notifications"/>
    </div>
@endsection
