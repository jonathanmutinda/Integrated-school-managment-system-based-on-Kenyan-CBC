@use('App\Support\AdminUi')

@php($admissions = $dash['admissions'])

<x-dashboard-card class="table-card admissions-card span-8">
    <x-section-title
        title="Recent Admissions"
        subtitle="Latest student registrations"
        action="View all admissions"
        :href="AdminUi::url('admin.admissions.index')"
        :sample="$admissions['sample'] ?? false"
    />

    @if (! empty($admissions['rows']))
        <div class="table-scroll">
            <table>
                <thead>
                    <tr><th>Admission No.</th><th>Student Name</th><th>Class</th><th>Date</th><th>Guardian</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($admissions['rows'] as $row)
                        <tr>
                            <td><strong class="admission-number">{{ $row['number'] }}</strong></td>
                            <td><strong>{{ $row['name'] }}</strong></td>
                            <td>{{ $row['class'] }}</td>
                            <td>{{ $row['date'] }}</td>
                            <td>{{ $row['guardian'] }}</td>
                            <td><x-status-badge :tone="$row['tone']">{{ $row['status'] }}</x-status-badge></td>
                            <td><button type="button" class="more-button" aria-label="More actions for {{ $row['name'] }}"><x-icon name="more" :size="18" /></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <x-empty-state icon="students" title="No admissions to show" text="Newly registered students will be listed here." />
    @endif
</x-dashboard-card>
