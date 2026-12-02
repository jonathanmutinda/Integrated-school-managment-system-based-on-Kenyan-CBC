@use('App\Support\AdminUi')

@php($school = $dash['school'])

<x-dashboard-card class="school-info span-12">
    <div class="school-info-main">
        <div class="school-big-logo"><x-icon name="school" :size="32" /></div>
        <div>
            <span>SCHOOL PROFILE</span>
            <h2>{{ $school['name'] }}</h2>
            @if ($school['motto'])
                <p>{{ $school['motto'] }}</p>
            @endif
        </div>
    </div>

    <div class="school-details">
        <div><span>School code</span><strong>{{ $school['code'] ?? '—' }}</strong></div>
        <div><span>Phone</span><strong>{{ $school['phone'] ?? '—' }}</strong></div>
        <div><span>Email</span><strong>{{ $school['email'] ?? '—' }}</strong></div>
        <div><span>Address</span><strong>{{ $school['address'] ?? '—' }}</strong></div>
        <div><span>Academic period</span><strong>{{ $school['period'] }}</strong></div>
    </div>

    <a class="secondary-button" href="{{ AdminUi::url('admin.settings.school') }}"><x-icon name="settings" :size="17" />Edit School Profile</a>
</x-dashboard-card>
