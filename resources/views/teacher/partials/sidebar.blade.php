@php
    $teacher = auth()->user()?->teacher;
    $school = auth()->user()?->school;
@endphp

<div id="sidebar-overlay" data-sidebar-close class="hidden fixed inset-0 bg-black/50 z-20 lg:hidden"></div>

<aside id="sidebar"
       class="fixed lg:static inset-y-0 left-0 z-30 w-64 flex-shrink-0 flex flex-col transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0"
       style="background-color: #0e2140">

    {{-- Logo --}}
    <div class="px-4 py-4 border-b border-white/10 flex items-center justify-between flex-shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: #2563eb">
                <span class="text-white font-bold text-xs font-display">{{ $school['short'] }}</span>
            </div>
            <div>
                <p class="font-semibold text-white text-[13px] leading-tight font-display">Nairobi Secondary</p>
                <p class="text-white/40 text-[11px]">School</p>
            </div>
        </div>
        <button type="button" data-sidebar-close aria-label="Close sidebar"
                class="lg:hidden p-1 rounded-md text-white/40 hover:text-white hover:bg-white/10 transition-colors">
            <x-icon name="close" class="w-4 h-4"/>
        </button>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 overflow-y-auto py-3 px-3 sidebar-scroll" aria-label="Main navigation">
        @foreach (\App\Support\TeacherData::nav() as $group)
            <div class="mb-1">
                @isset($group['heading'])
                    <p class="text-[10px] font-semibold text-white/30 uppercase tracking-widest px-3 pt-4 pb-1.5">
                        {{ $group['heading'] }}
                    </p>
                @endisset

                @foreach ($group['items'] as $item)
                    @php $active = \App\Support\TeacherData::isActive($item); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if ($active) aria-current="page" @endif
                       class="relative w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150 text-left mb-0.5 {{ $active ? 'bg-blue-600 text-white shadow-sm shadow-blue-950/20' : 'text-white/65 hover:bg-white/10 hover:text-white' }}">
                        @if ($active)
                            <span aria-hidden="true" class="absolute inset-y-2 left-0 w-0.5 rounded-r-full bg-white"></span>
                        @endif
                        <span class="{{ $active ? 'text-white' : 'text-white/50' }}">
                            <x-icon :name="$item['icon']" class="w-4 h-4"/>
                        </span>
                        <span class="flex-1 truncate">{{ $item['label'] }}</span>
                        @isset($item['badge'])
                            <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full leading-none">{{ $item['badge'] }}</span>
                        @endisset
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- Teacher profile --}}
    <div class="px-4 py-4 border-t border-white/10 flex-shrink-0">
        <a href="{{ route('profile') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 text-white text-xs font-semibold" style="background-color: #2563eb">
                {{ $teacher['initials'] }}
            </div>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-white truncate">{{ $teacher['name'] }}</p>
                <p class="text-[11px] text-white/40">{{ $teacher['role'] }}</p>
            </div>
            <span class="ml-auto p-1 rounded-md text-white/30 hover:text-white/60 transition-colors flex-shrink-0">
                <x-icon name="chev-right" class="w-3.5 h-3.5"/>
            </span>
        </a>
    </div>
</aside>
