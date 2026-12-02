@extends('layouts.adminlte')

@section('title', 'My Profile')

@section('content')
    <x-module-header title="My Profile" description="View and update your teacher contact details."/>

    <x-card>
        <div class="p-5 border-b border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold font-display">{{ $teacher['initials'] }}</div>
            <div>
                <h3 class="font-semibold text-gray-900 font-display">{{ $teacher['name'] }}</h3>
                <p class="text-sm text-gray-500">Teacher · TSC No. {{ $profile['tsc'] }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="p-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ([['name', 'Full name', 'text'], ['email', 'Email address', 'email'], ['phone', 'Phone number', 'tel'], ['staff_number', 'Staff number', 'text']] as [$field, $label, $type])
                    <label class="block">
                        <span class="block text-xs font-medium text-gray-600 mb-1.5">{{ $label }}</span>
                        <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $profile[$field]) }}"
                               class="w-full rounded-lg border px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 {{ $errors->has($field) ? 'border-red-400' : 'border-gray-200' }}">
                        @error($field) <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </label>
                @endforeach
            </div>

            <div class="mt-5 flex items-center justify-end gap-3">
                <x-flash/>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition-colors">Save Changes</button>
            </div>
        </form>
    </x-card>
@endsection
