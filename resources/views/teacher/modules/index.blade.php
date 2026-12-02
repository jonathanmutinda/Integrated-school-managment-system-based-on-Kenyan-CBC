
@extends('layouts.adminlte')

@section('title', $config['title'])

@section('content')
<div class="container-fluid py-4">

    {{-- Page heading --}}
    <div class="mb-4">
        <h2 class="fw-bold">{{ $config['title'] }}</h2>
        <p class="text-muted mb-0">{{ $config['description'] }}</p>
    </div>

    {{-- Statistics --}}
    @if(!empty($config['stats']))
        <div class="row g-3 mb-4">
            @foreach($config['stats'] as $stat)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <p class="text-muted mb-1">{{ $stat['label'] }}</p>
                            <h3 class="fw-bold mb-0">{{ $stat['value'] }}</h3>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Records table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                <div>
                    <h5 class="mb-1">{{ $config['title'] }}</h5>
                    <small class="text-muted">
                        {{ count($config['rows']) }} records in your teaching scope
                    </small>
                </div>

                <input
                    type="search"
                    id="teacherModuleSearch"
                    class="form-control"
                    style="max-width: 300px;"
                    placeholder="{{ $config['search'] }}"
                >
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0"
                       id="teacherModuleTable">

                    <thead class="table-light">
                        <tr>
                            @foreach($config['columns'] as $label)
                                <th class="text-muted small text-uppercase px-3 py-3">
                                    {{ $label }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($config['rows'] as $row)
                            <tr>
                                @foreach($config['columns'] as $key => $label)
                                    <td class="px-3 py-3">
                                        @if($key === 'status')
                                            @if($row[$key] === 'Active')
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ $row[$key] }}
                                                </span>
                                            @endif
                                        @else
                                            {{ $row[$key] ?? '—' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($config['columns']) }}"
                                    class="text-center py-5 text-muted">
                                    No records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('teacherModuleSearch');
    const table = document.getElementById('teacherModuleTable');

    if (!search || !table) return;

    search.addEventListener('input', function () {
        const term = this.value.toLowerCase();

        table.querySelectorAll('tbody tr').forEach(function (row) {
            row.hidden = !row.innerText.toLowerCase().includes(term);
        });
    });
});
</script>
@endpush
