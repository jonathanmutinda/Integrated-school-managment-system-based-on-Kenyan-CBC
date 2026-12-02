@props(['classes'])

@php
    $status = [
        'completed' => ['secondary', 'Completed'],
        'upcoming'  => ['primary', 'Upcoming'],
        'pending'   => ['light text-secondary border', 'Scheduled'],
    ];
@endphp

<x-card>
    <x-card-head title="My Classes">
        <x-view-all label="View All Classes"/>
    </x-card-head>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="small text-uppercase text-secondary">Class</th>
                    <th class="small text-uppercase text-secondary">Subject</th>
                    <th class="small text-uppercase text-secondary d-none d-sm-table-cell">Students</th>
                    <th class="small text-uppercase text-secondary d-none d-md-table-cell">Next Lesson</th>
                    <th class="small text-uppercase text-secondary">Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classes as $row)
                    @php [$badge, $label] = $status[$row['status']] ?? ['secondary', 'Scheduled']; @endphp
                    <tr>
                        <td class="fw-semibold small text-dark">{{ $row['cls'] }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-2 small text-secondary">
                                <x-subject-dot :subject="$row['subject']"/>
                                {{ $row['subject'] }}
                            </span>
                        </td>
                        <td class="small text-secondary d-none d-sm-table-cell">{{ $row['students'] }}</td>
                        <td class="small text-secondary d-none d-md-table-cell">{{ $row['next'] }}</td>
                        <td><span class="badge text-bg-{{ $badge }}">{{ $label }}</span></td>
                        <td><a href="#" class="btn btn-sm btn-outline-primary">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No classes assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
