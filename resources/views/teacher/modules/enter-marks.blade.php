@extends('layouts.adminlte')

@section('title', 'Enter Marks')

@section('content')
    <x-module-header title="Enter Marks" description="Record results only for assessments and classes assigned to you."/>

    <x-card>
        <x-card-head title="Assessment Details"/>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach ([['Class', 'Form 2A'], ['Subject', 'Mathematics'], ['Assessment', 'CAT 1']] as [$label, $value])
                <label class="block">
                    <span class="block text-xs font-medium text-gray-600 mb-1.5">{{ $label }}</span>
                    <select class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <option>{{ $value }}</option>
                    </select>
                </label>
            @endforeach
        </div>
    </x-card>

    <form method="POST" action="{{ route('enter-marks.store') }}">
        @csrf
        <x-card>
            <x-card-head title="Learner Marks"/>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-100">
                            @foreach (['Admission No.', 'Learner', 'Score / 100', 'Competency Level'] as $label)
                                <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3">{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($learners as $id => $name)
                            @php $score = old("marks.$id"); @endphp
                            <tr>
                                <td class="px-5 py-3 text-sm text-gray-500">{{ $id }}</td>
                                <td class="px-5 py-3 text-sm font-semibold text-gray-900">{{ $name }}</td>
                                <td class="px-5 py-3">
                                    <input type="number" min="0" max="100" name="marks[{{ $id }}]" value="{{ $score }}"
                                           aria-label="Score for {{ $name }}" data-level-input="level-{{ $id }}"
                                           class="w-24 rounded-lg border border-gray-200 px-3 py-2 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 @error("marks.$id") border-red-400 @enderror">
                                    @error("marks.$id") <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                </td>
                                <td class="px-5 py-3">
                                    <span id="level-{{ $id }}" class="inline-flex rounded-md px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600">{{ \App\Support\TeacherData::competencyLevel($score) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <x-flash/>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition-colors">Save Draft</button>
            </div>
        </x-card>
    </form>
@endsection
