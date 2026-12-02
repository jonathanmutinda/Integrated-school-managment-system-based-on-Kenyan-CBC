@use('App\Support\AdminUi')

<section class="welcome">
    <div>
        <p class="eyebrow">{{ $dash['dateLine'] }}</p>
        <h1>Good {{ $dash['greeting'] }}, {{ $dash['firstName'] }}</h1>
        <p>
            {{ $dash['schoolName'] }} <span>•</span> {{ $dash['year'] }} Academic Year
            @if ($dash['term'])
                <span>•</span> {{ $dash['term'] }}
            @endif
        </p>
    </div>

    <div class="welcome-meta">
        @if ($dash['termEndsIn'])
            <div>
                <x-icon name="calendar" :size="18" />
                <span><small>Term ends in</small><strong>{{ $dash['termEndsIn'] }}</strong></span>
            </div>
        @endif

        <a class="primary-button" href="{{ AdminUi::url('admin.students.create') }}"><x-icon name="plus" :size="17" />Quick create</a>
    </div>
</section>
