@php
    $user = auth()->user();
    $teacher = $user?->teacher;
    $title = trim($__env->yieldContent('page-title', 'Teacher Dashboard'));

    // Replace with the real notifications relationship when implemented.
    $unread

<header class="bg-white border-b border-gray-200 px-4 lg:px-6 h-14 flex items-center justify-between flex-shrink-0">
    <div class="flex items-center gap-3">
        <button type="button" data-sidebar-toggle aria-label="Toggle sidebar"
                class="p-2 rounded-lg hover:bg-gray-100 transition-colors text-gray-500 hover:text-gray-700">
            <x-icon name="menu" class="w-5 h-5"/>
        </button>
        <span class="hidden sm:block w-px h-5 bg-gray-200"></span>
        <h1 class="font-semibold text-gray-900 text-[15px] font-display">{{ $title }}</h1>
    </div>

    <div class="flex items-center gap-1.5">
        <a href="{{ route('notifications') }}" aria-label="Notifications" class="relative p-2 rounded-lg hover:bg-gray-100 transition-colors text-gray-500">
            <x-icon name="bell" class="w-5 h-5"/>
            <span class="absolute top-1.5 right-1.5 w-3.5 h-3.5 bg-red-500 text-white text-[9px] rounded-full flex items-center justify-center font-bold leading-none">{{ $unread }}</span>
        </a>

        <a href="{{ route('profile') }}" class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-100 transition-colors group ml-1">
            <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-white text-[11px] font-semibold" style="background-color: #2563eb">
                {{ $teacher['initials'] }}
            </div>
            <span class="hidden md:block text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">{{ $teacher['name'] }}</span>
            <x-icon name="chev-down" class="hidden md:block w-3.5 h-3.5 text-gray-400"/>
        </a>
    </div>
</header>