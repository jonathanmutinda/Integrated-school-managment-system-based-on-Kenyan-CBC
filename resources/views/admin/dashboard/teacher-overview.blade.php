@use('App\Support\AdminUi')

@php
    $teachers    = $dash['teachers'];
    $rows        = collect($teachers['rows'] ?? []);
    $departments = $rows->pluck('department')->filter()->unique()->sort()->values();
    $subjects    = $rows->flatMap(fn ($row) => array_map('trim', explode(',', $row['subjects'] ?? '')))->filter()->unique()->sort()->values();
    $statuses    = $rows->pluck('status')->filter()->unique()->sort()->values();
@endphp

<x-dashboard-card class="table-card span-8">
    <x-section-title
        title="Teacher Overview"
        subtitle="Staff workload and attendance"
        action="View all teachers"
        :href="AdminUi::url('admin.teachers.index')"
        :sample="$teachers['sample'] ?? false"
    />

    @if ($rows->isNotEmpty())
        <div class="filters" data-teacher-filters="#teacher-table">
            @if ($departments->isNotEmpty())
                <select data-filter="department" aria-label="Filter by department">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department }}">{{ $department }}</option>
                    @endforeach
                </select>
            @endif

            <select data-filter="subjects" aria-label="Filter by subject">
                <option value="">All subjects</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject }}">{{ $subject }}</option>
                @endforeach
            </select>

            <select data-filter="status" aria-label="Filter by status">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}">{{ $status }}</option>
                @endforeach
            </select>
        </div>

        <div class="table-scroll">
            <table id="teacher-table">
                <thead>
                    <tr><th>Teacher</th><th>Subjects</th><th>Classes</th><th>Students</th><th>Attendance</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr data-row
                            data-department="{{ $row['department'] ?? '' }}"
                            data-subjects="{{ collect(explode(',', $row['subjects'] ?? ''))->map(fn ($s) => trim($s))->filter()->implode('|') }}"
                            data-status="{{ $row['status'] }}">
                            <td>
                                <div class="table-avatar a{{ $loop->index % 4 }}">{{ AdminUi::initials($row['name']) }}</div>
                                <strong>{{ $row['name'] }}</strong>
                            </td>
                            <td>{{ $row['subjects'] }}</td>
                            <td>{{ $row['classes'] }}</td>
                            <td>{{ $row['students'] }}</td>
                            <td><strong>{{ $row['attendance'] }}</strong></td>
                            <td><x-status-badge :tone="$row['status'] === 'Active' ? 'green' : 'orange'">{{ $row['status'] }}</x-status-badge></td>
                            <td><button type="button" class="more-button" aria-label="More actions for {{ $row['name'] }}"><x-icon name="more" :size="18" /></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <x-empty-state icon="teachers" title="Teacher workload is not available yet" text="Subjects, classes and attendance per teacher need teacher-subject allocations and attendance records." />
    @endif
</x-dashboard-card>
