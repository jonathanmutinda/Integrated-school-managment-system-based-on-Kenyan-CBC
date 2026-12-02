@php
    // [label, icon, tone, named route]
    $quickActions = [
        ['Register Student', 'students', 'blue',   'admin.students.create'],
        ['Add Teacher',      'teachers', 'violet', 'admin.teachers.create'],
        ['Create Subject',   'book',     'orange', 'admin.subjects.create'],
        ['Assign Subject',   'academic', 'cyan',   'admin.subject-allocations.create'],
        ['Record Payment',   'wallet',   'green',  'admin.fees.payments'],
        ['Generate Report',  'reports',  'slate',  'admin.reports.students'],
    ];
@endphp

<section class="quick-actions">
    <div><span>Quick Actions</span><small>Common administration tasks</small></div>

    <div class="quick-list">
        @foreach ($quickActions as [$label, $icon, $tone, $route])
            <x-action-button :label="$label" :icon="$icon" :tone="$tone" :route="$route" />
        @endforeach
    </div>
</section>
