
@php
    $terms = ['Term 1', 'Term 2', 'Term 3'];

    $structure = $structure ?? null;

    // Existing fee items for editing
    $defaultItems = $structure
        ? $structure->items->map(function ($item) {
            return [
                'term' => $item->term,
                'name' => $item->name,
                'amount' => $item->amount,
                'is_optional' => $item->is_optional ? 1 : 0,
            ];
        })->toArray()
        : [
            [
                'term' => 'Term 1',
                'name' => '',
                'amount' => '',
                'is_optional' => 0,
            ],
        ];

    // Existing payment schedules for editing
    $defaultSchedules = $structure
        ? $structure->schedules->map(function ($schedule) {
            return [
                'term' => $schedule->term,
                'name' => $schedule->name,
                'percentage' => $schedule->percentage,
                'due_date' => $schedule->due_date
                    ? $schedule->due_date->format('Y-m-d')
                    : '',
            ];
        })->toArray()
        : [];

    $oldItems = old('items', $defaultItems);
    $oldSchedules = old('schedules', $defaultSchedules);

    $itemIndex = count($oldItems)
        ? max(array_keys($oldItems)) + 1
        : 0;

    $scheduleIndex = count($oldSchedules)
        ? max(array_keys($oldSchedules)) + 1
        : 0;
@endphp

<form
    method="POST"
    action="{{ $structure
        ? route('accountant.fees.structure.update', $structure->id)
        : route('accountant.fees.structure.store') }}"
>
    @csrf

    @if($structure)
        @method('PUT')
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1. ANNUAL FEE STRUCTURE DETAILS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">Annual Fee Structure Details</h5>
            <small class="text-muted">
                Define the academic year and students this structure applies to.
            </small>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Structure Name *</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $structure?->name) }}"
                        placeholder="e.g. Grade 7 Annual Fees 2027"
                        required
                    >
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Academic Year *</label>
                    <input
                        type="text"
                        name="academic_year"
                        class="form-control"
                        value="{{ old('academic_year', $structure?->academic_year ?? date('Y')) }}"
                        list="academic-years"
                        required
                    >

                    <datalist id="academic-years">
                        @foreach($academicYears as $year)
                            <option value="{{ $year }}">
                        @endforeach
                    </datalist>

                    @error('academic_year')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Grade *</label>
                    <select name="grade" class="form-select" required>
                        <option value="">Select Grade</option>

                        @foreach($grades as $grade)
                            <option
                                value="{{ $grade }}"
                                @selected(old('grade', $structure?->grade) == $grade)
                            >
                                {{ $grade }}
                            </option>
                        @endforeach
                    </select>

                    @error('grade')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stream</label>
                    <input
                        type="text"
                        name="stream"
                        class="form-control"
                        value="{{ old('stream', $structure?->stream) }}"
                        placeholder="e.g. East, West or leave blank for all streams"
                    >

                    @error('stream')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Student Category *</label>
                    <select name="student_category" class="form-select" required>
                        <option
                            value="day"
                            @selected(old('student_category', $structure?->student_category ?? 'day') === 'day')
                        >
                            Day
                        </option>

                        <option
                            value="boarding"
                            @selected(old('student_category', $structure?->student_category) === 'boarding')
                        >
                            Boarding
                        </option>

                        <option
                            value="both"
                            @selected(old('student_category', $structure?->student_category) === 'both')
                        >
                            Both
                        </option>
                    </select>

                    @error('student_category')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>
    </div>


    {{-- 2. TERM-SPECIFIC FEE ITEMS --}}
    @foreach($terms as $termIndex => $term)

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-1">{{ $term }} Fee Items</h5>
                <small class="text-muted">
                    Configure compulsory and optional charges for {{ strtolower($term) }}.
                </small>
            </div>

            <div class="card-body">

                {{-- COMPULSORY ITEMS --}}
                <div class="mb-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">
                                <i class="bi bi-check-circle text-primary me-1"></i>
                                Compulsory Items
                            </h6>
                            <small class="text-muted">
                                These items contribute to the main school fee total and balance.
                            </small>
                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-primary btn-sm add-fee-item"
                            data-term="{{ $term }}"
                            data-term-index="{{ $termIndex }}"
                            data-optional="0"
                            data-target="compulsory-items-{{ $termIndex }}"
                        >
                            <i class="bi bi-plus-lg me-1"></i>
                            Add Compulsory Item
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Fee Item / Votehead</th>
                                    <th style="width: 220px;">Amount (KSh)</th>
                                    <th style="width: 70px;"></th>
                                </tr>
                            </thead>

                            <tbody id="compulsory-items-{{ $termIndex }}">
                                @foreach($oldItems as $i => $item)
                                    @if(
                                        ($item['term'] ?? 'Term 1') === $term
                                        && (int)($item['is_optional'] ?? 0) === 0
                                    )
                                        <tr>
                                            <td>
                                                <input
                                                    type="hidden"
                                                    name="items[{{ $i }}][term]"
                                                    value="{{ $term }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="items[{{ $i }}][is_optional]"
                                                    value="0"
                                                >

                                                <input
                                                    type="text"
                                                    name="items[{{ $i }}][name]"
                                                    class="form-control"
                                                    value="{{ $item['name'] ?? '' }}"
                                                    placeholder="e.g. Tuition"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="number"
                                                    name="items[{{ $i }}][amount]"
                                                    class="form-control fee-amount"
                                                    data-term-index="{{ $termIndex }}"
                                                    data-optional="0"
                                                    value="{{ $item['amount'] ?? '' }}"
                                                    min="0"
                                                    step="0.01"
                                                    placeholder="0.00"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger btn-sm remove-row"
                                                    title="Remove fee item"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end">
                        <div class="text-end">
                            <small class="text-muted">Compulsory subtotal</small>
                            <div class="fw-bold" id="compulsory-total-{{ $termIndex }}">
                                KSh 0.00
                            </div>
                        </div>
                    </div>

                </div>


                <hr class="my-4">


                {{-- OPTIONAL ITEMS --}}
                <div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">
                                <i class="bi bi-plus-circle text-warning me-1"></i>
                                Optional Items
                            </h6>
                            <small class="text-muted">
                                Independent charges that are not included in the main school fee balance.
                            </small>
                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-warning btn-sm add-fee-item"
                            data-term="{{ $term }}"
                            data-term-index="{{ $termIndex }}"
                            data-optional="1"
                            data-target="optional-items-{{ $termIndex }}"
                        >
                            <i class="bi bi-plus-lg me-1"></i>
                            Add Optional Item
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Fee Item / Votehead</th>
                                    <th style="width: 220px;">Amount (KSh)</th>
                                    <th style="width: 70px;"></th>
                                </tr>
                            </thead>

                            <tbody id="optional-items-{{ $termIndex }}">
                                @foreach($oldItems as $i => $item)
                                    @if(
                                        ($item['term'] ?? 'Term 1') === $term
                                        && (int)($item['is_optional'] ?? 0) === 1
                                    )
                                        <tr>
                                            <td>
                                                <input
                                                    type="hidden"
                                                    name="items[{{ $i }}][term]"
                                                    value="{{ $term }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="items[{{ $i }}][is_optional]"
                                                    value="1"
                                                >

                                                <input
                                                    type="text"
                                                    name="items[{{ $i }}][name]"
                                                    class="form-control"
                                                    value="{{ $item['name'] ?? '' }}"
                                                    placeholder="e.g. Transport"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="number"
                                                    name="items[{{ $i }}][amount]"
                                                    class="form-control fee-amount"
                                                    data-term-index="{{ $termIndex }}"
                                                    data-optional="1"
                                                    value="{{ $item['amount'] ?? '' }}"
                                                    min="0"
                                                    step="0.01"
                                                    placeholder="0.00"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger btn-sm remove-row"
                                                    title="Remove fee item"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end">
                        <div class="text-end">
                            <small class="text-muted">Optional subtotal</small>
                            <div class="fw-bold" id="optional-total-{{ $termIndex }}">
                                KSh 0.00
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    @endforeach


    {{-- 3. ANNUAL FEE SUMMARY --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">Annual Fee Summary</h5>
            <small class="text-muted">
                Automatically calculated from the fee items entered above.
            </small>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="p-3 rounded border h-100">
                        <small class="text-muted">Compulsory Annual Fees</small>
                        <h4 class="fw-bold text-primary mb-0" id="annual-compulsory">
                            KSh 0.00
                        </h4>
                        <small class="text-muted">
                            Included in the main fee balance
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded border h-100">
                        <small class="text-muted">Optional Annual Fees</small>
                        <h4 class="fw-bold text-warning mb-0" id="annual-optional">
                            KSh 0.00
                        </h4>
                        <small class="text-muted">
                            Tracked independently
                        </small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded border h-100">
                        <small class="text-muted">Main Annual Fee Total</small>
                        <h4 class="fw-bold text-success mb-0" id="annual-main-total">
                            KSh 0.00
                        </h4>
                        <small class="text-muted">
                            Compulsory items only
                        </small>
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- 4. TERM-SPECIFIC PAYMENT SCHEDULES --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">Payment Schedules</h5>
            <small class="text-muted">
                Set instalments separately for each term.
                Each term's percentages must total 100% when schedules are configured.
            </small>
        </div>

        <div class="card-body">

            @foreach($terms as $termIndex => $term)

                <div class="{{ $termIndex < 2 ? 'mb-4 pb-4 border-bottom' : '' }}">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold mb-0">{{ $term }} Instalments</h6>
                            <small class="text-muted">
                                Instalment percentages for {{ strtolower($term) }}.
                            </small>
                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-primary btn-sm add-schedule"
                            data-term="{{ $term }}"
                            data-target="schedules-{{ $termIndex }}"
                        >
                            <i class="bi bi-plus-lg me-1"></i>
                            Add Instalment
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Instalment Name</th>
                                    <th style="width: 180px;">Percentage (%)</th>
                                    <th style="width: 200px;">Due Date</th>
                                    <th style="width: 70px;"></th>
                                </tr>
                            </thead>

                            <tbody id="schedules-{{ $termIndex }}">
                                @foreach($oldSchedules as $i => $schedule)
                                    @if(($schedule['term'] ?? '') === $term)
                                        <tr>
                                            <td>
                                                <input
                                                    type="hidden"
                                                    name="schedules[{{ $i }}][term]"
                                                    value="{{ $term }}"
                                                >

                                                <input
                                                    type="text"
                                                    name="schedules[{{ $i }}][name]"
                                                    class="form-control"
                                                    value="{{ $schedule['name'] ?? '' }}"
                                                    placeholder="e.g. First Instalment"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="number"
                                                    name="schedules[{{ $i }}][percentage]"
                                                    class="form-control"
                                                    value="{{ $schedule['percentage'] ?? '' }}"
                                                    min="0"
                                                    max="100"
                                                    step="0.01"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="date"
                                                    name="schedules[{{ $i }}][due_date]"
                                                    class="form-control"
                                                    value="{{ $schedule['due_date'] ?? '' }}"
                                                >
                                            </td>

                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger btn-sm remove-row"
                                                    title="Remove instalment"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            @endforeach

            @error('schedules')
                <div class="alert alert-danger py-2 mb-0">
                    {{ $message }}
                </div>
            @enderror

        </div>
    </div>


    {{-- FORM ACTIONS --}}
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a
            href="{{ $structure
                ? route('accountant.fees.structure.show', $structure->id)
                : route('accountant.fees.structure') }}"
            class="btn btn-outline-secondary"
        >
            Cancel
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle me-1"></i>

            {{ $structure
                ? 'Update Annual Fee Structure'
                : 'Save Annual Fee Structure' }}
        </button>

    </div>

</form>


{{-- DYNAMIC FORM SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    let itemIndex = {{ $itemIndex }};
    let scheduleIndex = {{ $scheduleIndex }};

    // FORMAT CURRENCY
    function formatMoney(amount) {
        return 'KSh ' + Number(amount || 0).toLocaleString('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }


    // CALCULATE TERM AND ANNUAL TOTALS
    function calculateFeeTotals() {

        let annualCompulsory = 0;
        let annualOptional = 0;

        @foreach($terms as $termIndex => $term)

            let termCompulsory{{ $termIndex }} = 0;
            let termOptional{{ $termIndex }} = 0;

            document.querySelectorAll(
                '.fee-amount[data-term-index="{{ $termIndex }}"]'
            ).forEach(function (input) {

                const amount = parseFloat(input.value) || 0;
                const optional = input.dataset.optional === '1';

                if (optional) {
                    termOptional{{ $termIndex }} += amount;
                } else {
                    termCompulsory{{ $termIndex }} += amount;
                }
            });

            document.getElementById('compulsory-total-{{ $termIndex }}')
                .textContent = formatMoney(termCompulsory{{ $termIndex }});

            document.getElementById('optional-total-{{ $termIndex }}')
                .textContent = formatMoney(termOptional{{ $termIndex }});

            annualCompulsory += termCompulsory{{ $termIndex }};
            annualOptional += termOptional{{ $termIndex }};

        @endforeach

        document.getElementById('annual-compulsory')
            .textContent = formatMoney(annualCompulsory);

        document.getElementById('annual-optional')
            .textContent = formatMoney(annualOptional);

        // Optional items are deliberately excluded here.
        document.getElementById('annual-main-total')
            .textContent = formatMoney(annualCompulsory);
    }


    // ADD FEE ITEM
    document.querySelectorAll('.add-fee-item').forEach(function (button) {

        button.addEventListener('click', function () {

            const term = this.dataset.term;
            const termIndex = this.dataset.termIndex;
            const optional = this.dataset.optional;
            const target = document.getElementById(this.dataset.target);

            const row = `
                <tr>
                    <td>
                        <input
                            type="hidden"
                            name="items[${itemIndex}][term]"
                            value="${term}"
                        >

                        <input
                            type="hidden"
                            name="items[${itemIndex}][is_optional]"
                            value="${optional}"
                        >

                        <input
                            type="text"
                            name="items[${itemIndex}][name]"
                            class="form-control"
                            placeholder="${optional === '1' ? 'e.g. Transport' : 'e.g. Tuition'}"
                            required
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            name="items[${itemIndex}][amount]"
                            class="form-control fee-amount"
                            data-term-index="${termIndex}"
                            data-optional="${optional}"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
                            required
                        >
                    </td>

                    <td>
                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm remove-row"
                            title="Remove fee item"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            target.insertAdjacentHTML('beforeend', row);

            itemIndex++;

            calculateFeeTotals();
        });

    });


    // ADD INSTALMENT
    document.querySelectorAll('.add-schedule').forEach(function (button) {

        button.addEventListener('click', function () {

            const term = this.dataset.term;
            const target = document.getElementById(this.dataset.target);

            const row = `
                <tr>
                    <td>
                        <input
                            type="hidden"
                            name="schedules[${scheduleIndex}][term]"
                            value="${term}"
                        >

                        <input
                            type="text"
                            name="schedules[${scheduleIndex}][name]"
                            class="form-control"
                            placeholder="Instalment name"
                            required
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            name="schedules[${scheduleIndex}][percentage]"
                            class="form-control"
                            min="0"
                            max="100"
                            step="0.01"
                            placeholder="e.g. 50"
                            required
                        >
                    </td>

                    <td>
                        <input
                            type="date"
                            name="schedules[${scheduleIndex}][due_date]"
                            class="form-control"
                        >
                    </td>

                    <td>
                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm remove-row"
                            title="Remove instalment"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            target.insertAdjacentHTML('beforeend', row);

            scheduleIndex++;
        });

    });


    // UPDATE TOTALS WHEN AMOUNTS CHANGE
    document.addEventListener('input', function (event) {

        if (event.target.classList.contains('fee-amount')) {
            calculateFeeTotals();
        }

    });


    // REMOVE FEE ITEM OR INSTALMENT
    document.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-row');

        if (button) {
            button.closest('tr').remove();
            calculateFeeTotals();
        }

    });


    // INITIAL TOTALS
    calculateFeeTotals();

});
</script>
