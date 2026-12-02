@props(['actions'])

<section>
    <h3 class="text-sm font-semibold text-gray-600 mb-3 font-display">Quick Actions</h3>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach ($actions as $a)
            <a href="{{ route($a['route']) }}"
               class="flex items-center justify-center gap-2.5 px-4 py-3 rounded-xl font-medium text-sm transition-all duration-150 hover:scale-[1.02] active:scale-[0.98] {{ $a['primary'] ? 'bg-blue-600 text-white hover:bg-blue-700 shadow-sm shadow-blue-100' : 'bg-white text-gray-700 border border-gray-200 hover:border-blue-300 hover:text-blue-600 shadow-sm' }}">
                <span class="{{ $a['primary'] ? 'text-blue-200' : 'text-gray-400' }}">
                    <x-icon :name="$a['icon']" class="w-5 h-5"/>
                </span>
                {{ $a['label'] }}
            </a>
        @endforeach
    </div>
</section>
