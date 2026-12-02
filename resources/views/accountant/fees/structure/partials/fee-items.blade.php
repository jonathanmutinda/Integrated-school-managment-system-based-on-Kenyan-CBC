
@php
    $isEdit = isset($structure);
    $source = $structure ?? ($duplicate ?? null);

    $items = old('items', $source
        ? $source->items->map(fn($item) => [
            'name' => $item->name,
            'amount' => $item->amount,
            'is_optional' => $item->is_optional,
        ])->toArray()
        : [['name' => 'Tuition', 'amount' => '', 'is_optional' => false]]
    );

    $schedules = old('schedules', $source
        ? $source->schedules->map(fn($schedule) => [
            'name' => $schedule->name,
            'percentage' => $schedule->percentage,
            'due_date' => $schedule->due_date?->format('Y-m-d'),
        ])->toArray()
        : []
    );
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        Please correct the highlighted errors.
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ $isEdit
        ? route('accountant.fees.structure.update', $structure->id)
        : route('accountant.fees.structure.store') }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Basic Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Structure Name *</label>
                    <input name="name" class="form-control" required
                           value="{{ old('name', $source?->name) }}"
                           placeholder="e.g. Grade 7 Term 1 Fees">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Academic Year *</label>
                    <input name="academic_year" class="form-control" required
                           value="{{ old('academic_year', $source?->academic_year ?? '2026') }}"
                           placeholder="2026">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Term *</label>
                    <select name="term" class="form-select" required>
                        @foreach(['Term 1', 'Term 2', 'Term 3'] as $term)
                            <option value="{{ $term }}"
                                @selected(old('term', $source?->term) === $term)>
                                {{ $term }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Grade *</label>
                    <input name="grade" class="form-control" required
                           value="{{ old('grade', $source?->grade) }}"
                           placeholder="e.g. Grade 7">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Stream</label>
                    <input name="stream" class="form-control"
                           value="{{ old('stream', $source?->stream) }}"
                           placeholder="Leave blank for all streams">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Student Category *</label>
                    <select name="student_category" class="form-select" required>
                        @foreach(['day', 'boarding', 'both'] as $category)
                            <option value="{{ $category }}"
                                @selected(old('student_category', $source?->student_category ?? 'day') === $category)>
                                {{ ucfirst($category) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between">
            <h5 class="mb-0 fw-bold">Fee Items</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-fee-item">
                <i class="bi bi-plus-lg"></i> Add Fee Item
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="fee-items-table">
                    <thead class="table-light">
                        <tr>
                            <th>Fee Description</th>
                            <th>Amount (KSh)</th>
                            <th>Optional</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $i => $item)
                        <tr>
                            <td>
                                <input name="items[{{ $i }}][name]"
                                       class="form-control" required
                                       value="{{ $item['name'] }}">
                            </td>
                            <td>
                                <input type="number" min="0.01" step="0.01"
                                       name="items[{{ $i }}][amount]"
                                       class="form-control fee-amount" required
                                       value="{{ $item['amount'] }}">
                            </td>
                            <td>
                                <input type="hidden"
                                       name="items[{{ $i }}][is_optional]" value="0">
                                <input type="checkbox"
                                       name="items[{{ $i }}][is_optional]" value="1"
                                       @checked($item['is_optional'])>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end fs-5 fw-bold">
                Total: KSh <span id="fee-total">0.00</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between">
            <h5 class="mb-0 fw-bold">Payment Schedule</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-schedule">
                <i class="bi bi-plus-lg"></i> Add Instalment
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="schedule-table">
                    <thead class="table-light">
                        <tr>
                            <th>Instalment Name</th>
                            <th>Percentage (%)</th>
                            <th>Due Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($schedules as $i => $schedule)
                        <tr>
                            <td>
                                <input name="schedules[{{ $i }}][name]"
                                       class="form-control" required
                                       value="{{ $schedule['name'] }}">
                            </td>
                            <td>
                                <input type="number" min="0.01" max="100"
                                       step="0.01"
                                       name="schedules[{{ $i }}][percentage]"
                                       class="form-control" required
                                       value="{{ $schedule['percentage'] }}">
                            </td>
                            <td>
                                <input type="date"
                                       name="schedules[{{ $i }}][due_date]"
                                       class="form-control"
                                       value="{{ $schedule['due_date'] }}">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <small class="text-muted">Instalment percentages must not exceed 100%.</small>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('accountant.fees.structure') }}"
           class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i>
            {{ $isEdit ? 'Update Fee Structure' : 'Save as Draft' }}
        </button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const itemBody = document.querySelector('#fee-items-table tbody');
    const scheduleBody = document.querySelector('#schedule-table tbody');

    function updateTotal() {
        let total = 0;

        itemBody.querySelectorAll('tr').forEach(row => {
    const amount = Number(row.querySelector('.fee-amount')?.value || 0);
    const optional = row.querySelector(
        'input[type="checkbox"][name$="[is_optional]"]'
    );

    if (!optional?.checked) {
        total += amount;
    }
      });

        document.getElementById('fee-total').textContent =
            total.toLocaleString('en-KE', {minimumFractionDigits: 2});
    }

    function renumber(body, prefix) {
        body.querySelectorAll('tr').forEach((row, index) => {
            row.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(
                    new RegExp(prefix + '\\[\\d+\\]'),
                    `${prefix}[${index}]`
                );
            });
        });
    }

    document.getElementById('add-fee-item').addEventListener('click', () => {
        const i = itemBody.querySelectorAll('tr').length;
        itemBody.insertAdjacentHTML('beforeend', `
            <tr>
                <td><input name="items[${i}][name]" class="form-control" required></td>
                <td><input type="number" min="0.01" step="0.01"
                    name="items[${i}][amount]" class="form-control fee-amount" required></td>
                <td>
                    <input type="hidden" name="items[${i}][is_optional]" value="0">
                    <input type="checkbox" name="items[${i}][is_optional]" value="1">
                </td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">
                    <i class="bi bi-trash"></i></button></td>
            </tr>
        `);
    });

    document.getElementById('add-schedule').addEventListener('click', () => {
        const i = scheduleBody.querySelectorAll('tr').length;
        scheduleBody.insertAdjacentHTML('beforeend', `
            <tr>
                <td><input name="schedules[${i}][name]" class="form-control" required></td>
                <td><input type="number" min="0.01" max="100" step="0.01"
                    name="schedules[${i}][percentage]" class="form-control" required></td>
                <td><input type="date" name="schedules[${i}][due_date]" class="form-control"></td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">
                    <i class="bi bi-trash"></i></button></td>
            </tr>
        `);
    });

    document.addEventListener('click', event => {
        const button = event.target.closest('.remove-row');
        if (!button) return;

        const row = button.closest('tr');
        const body = row.parentElement;
        row.remove();

        if (body === itemBody) {
            renumber(itemBody, 'items');
            updateTotal();
        } else {
            renumber(scheduleBody, 'schedules');
        }
    });

    document.addEventListener('input', event => {
        if (event.target.classList.contains('fee-amount')) updateTotal();
    });

    updateTotal();
});
</script>
@endpush
