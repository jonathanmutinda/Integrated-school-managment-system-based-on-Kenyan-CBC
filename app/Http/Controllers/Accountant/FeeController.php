<?php

namespace App\Http\Controllers\Accountant;

use App\Models\FeeStructure;
use App\Models\Student;
use App\Models\FeePayment;
use App\Models\StudentFeeAssignment;
use App\Models\PaymentPlan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\StudentFeeItemAssignment;
use Illuminate\Support\Facades\DB;

class FeeController extends AccountantController
{
    /**
     * Get the authenticated accountant's school ID.
     */
    protected function schoolId(): int
{
    $schoolId = auth()->user()->school_id;

    abort_if(!$schoolId, 403, 'Your account is not linked to a school.');

    return (int) $schoolId;
}
    /**
     * Retrieve a fee structure belonging to the current school.
     */
    private function schoolStructure(int $id): FeeStructure
    {
        return FeeStructure::query()
            ->where('school_id', $this->schoolId())
            ->with(['items', 'schedules'])
            ->findOrFail($id);
    }

    /**
 * Convert fee structure grades into the format stored in students.grade.
 *
 * Example: "Grade 7" becomes 7.
 * Non-numeric grades such as PP1 and PP2 remain unchanged.
 */
private function studentGradeValue($grade): string|int|null
{
    $grade = trim((string) $grade);

    if (preg_match('/^Grade\s+(\d+)$/i', $grade, $matches)) {
        return (int) $matches[1];
    }

    return $grade !== '' ? $grade : null;
}

    /**
     * Validate fee structure data.
     */
    private function validateStructure(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', 'string', 'max:20'],
            'grade' => ['required', 'string', 'max:100'],
            'stream' => ['nullable', 'string', 'max:100'],
            'student_category' => ['required', 'in:day,boarding,both'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.term' => ['required', 'in:Term 1,Term 2,Term 3'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.amount' => ['required', 'numeric', 'min:0'],
            'items.*.is_optional' => ['nullable', 'boolean'],

            'schedules' => ['nullable', 'array'],
            'schedules.*.term' => ['required', 'in:Term 1,Term 2,Term 3'],
            'schedules.*.name' => ['required', 'string', 'max:255'],
            'schedules.*.percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'schedules.*.due_date' => ['nullable', 'date'],
        ]);

        $schedules = collect($validated['schedules'] ?? []);

        foreach (['Term 1', 'Term 2', 'Term 3'] as $term) {
            $termSchedules = $schedules->where('term', $term);

            if (
                $termSchedules->isNotEmpty() &&
                abs($termSchedules->sum('percentage') - 100) > 0.01
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'schedules' => "Payment schedule percentages for {$term} must total 100%.",
                ]);
            }
        }

        return $validated;
    }

    /**
     * Save fee items and payment schedules to a structure.
     */
    private function saveStructureDetails(
        FeeStructure $structure,
        array $validated
    ): void {
        foreach ($validated['items'] as $item) {
            $structure->items()->create([
                'term' => $item['term'],
                'name' => $item['name'],
                'amount' => $item['amount'],
                'is_optional' => (bool) ($item['is_optional'] ?? false),
            ]);
        }

        foreach ($validated['schedules'] ?? [] as $schedule) {
            $structure->schedules()->create([
                'term' => $schedule['term'],
                'name' => $schedule['name'],
                'percentage' => $schedule['percentage'],
                'due_date' => $schedule['due_date'] ?? null,
            ]);
        }

        // Only compulsory items contribute to the annual total.
        $structure->recalculateTotal();
    }

    /**
     * Display annual fee structures.
     */
    public function structure(Request $request): View
    {
        $schoolId = $this->schoolId();

        $query = FeeStructure::query()
            ->where('school_id', $schoolId)
            ->with(['items'])
            ->withCount(['items', 'assignments'])
            ->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('grade', 'like', "%{$search}%")
                    ->orWhere('stream', 'like', "%{$search}%")
                    ->orWhere('academic_year', 'like', "%{$search}%");
            });
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $feeStructures = $query
            ->paginate(10)
            ->withQueryString();

        $academicYears = FeeStructure::query()
            ->where('school_id', $schoolId)
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        $statistics = [
            'total' => FeeStructure::where('school_id', $schoolId)->count(),

            'published' => FeeStructure::where('school_id', $schoolId)
                ->where('status', 'published')
                ->count(),

            'draft' => FeeStructure::where('school_id', $schoolId)
                ->where('status', 'draft')
                ->count(),

            'archived' => FeeStructure::where('school_id', $schoolId)
                ->where('status', 'archived')
                ->count(),
        ];

        return $this->render('accountant.fees.structure.index', [
            'structures' => $feeStructures,
            'academicYears' => $academicYears,
            'stats' => $statistics,
        ]);
    }

    /**
     * Display the create fee structure page.
     */
    public function create(): View
    {
        $schoolId = $this->schoolId();

        $grades = [
            'PP1',
            'PP2',
            'Grade 1',
            'Grade 2',
            'Grade 3',
            'Grade 4',
            'Grade 5',
            'Grade 6',
            'Grade 7',
            'Grade 8',
            'Grade 9',
            'Grade 10',
        ];

        $academicYears = FeeStructure::query()
            ->where('school_id', $schoolId)
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        return $this->render('accountant.fees.structure.create', [
            'academicYears' => $academicYears,
            'grades' => $grades,
        ]);
    }

    /**
     * Store a new annual fee structure.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStructure($request);
        $schoolId = $this->schoolId();

        DB::transaction(function () use ($validated, $schoolId) {
            $structure = FeeStructure::create([
                'school_id' => $schoolId,
                'name' => $validated['name'],
                'academic_year' => $validated['academic_year'],
                'grade' => $validated['grade'],
                'stream' => $validated['stream'] ?? null,
                'student_category' => $validated['student_category'],
                'total_amount' => 0,
                'status' => 'draft',
            ]);

            $this->saveStructureDetails($structure, $validated);
        });

        return redirect()
            ->route('accountant.fees.structure')
            ->with('success', 'Annual fee structure created successfully.');
    }

    /**
     * Display an individual fee structure.
     */
    public function show(int $id): View
    {
        $structure = $this->schoolStructure($id);

        return $this->render('accountant.fees.structure.show', [
            'structure' => $structure,
        ]);
    }

    /**
     * Display the edit form.
     */
    public function edit(int $feeStructure): View
    {
        $structure = $this->schoolStructure($feeStructure);

        abort_unless(
            $structure->status === 'draft',
            403,
            'Only draft fee structures can be edited.'
        );

        abort_if(
            $structure->assignments()->exists(),
            403,
            'This fee structure already has learner assignments and cannot be edited.'
        );

        $schoolId = $this->schoolId();

        $grades = [
            'PP1',
            'PP2',
            'Grade 1',
            'Grade 2',
            'Grade 3',
            'Grade 4',
            'Grade 5',
            'Grade 6',
            'Grade 7',
            'Grade 8',
            'Grade 9',
            'Grade 10',
        ];

        $academicYears = FeeStructure::query()
            ->where('school_id', $schoolId)
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        return $this->render('accountant.fees.structure.edit', [
            'structure' => $structure,
            'academicYears' => $academicYears,
            'grades' => $grades,
        ]);
    }

    /**
     * Update an existing draft fee structure.
     */
    public function update(Request $request, int $feeStructure): RedirectResponse
    {
        $structure = $this->schoolStructure($feeStructure);

        abort_unless(
            $structure->status === 'draft',
            403,
            'Only draft fee structures can be updated.'
        );

        abort_if(
            $structure->assignments()->exists(),
            403,
            'This fee structure already has learner assignments and cannot be edited.'
        );

        $validated = $this->validateStructure($request);

        DB::transaction(function () use ($structure, $validated) {
            $structure->update([
                'name' => $validated['name'],
                'academic_year' => $validated['academic_year'],
                'grade' => $validated['grade'],
                'stream' => $validated['stream'] ?? null,
                'student_category' => $validated['student_category'],
            ]);

            // Replace the existing items and schedules with the submitted ones.
            $structure->items()->delete();
            $structure->schedules()->delete();

            $this->saveStructureDetails($structure, $validated);
        });

        return redirect()
            ->route('accountant.fees.structure.show', $structure->id)
            ->with('success', 'Fee structure updated successfully.');
    }

    /**
     * Duplicate a fee structure as a new draft.
     */
    public function duplicate(int $feeStructure): RedirectResponse
    {
        $original = $this->schoolStructure($feeStructure);

        if ($original->status === 'archived') {
            return back()->with('error', 'Archived fee structures cannot be duplicated.');
        }

        DB::transaction(function () use ($original) {
            $copy = FeeStructure::create([
                'school_id' => $this->schoolId(),
                'name' => $original->name . ' (Copy)',
                'academic_year' => $original->academic_year,
                'grade' => $original->grade,
                'stream' => $original->stream,
                'student_category' => $original->student_category,
                'total_amount' => 0,
                'status' => 'draft',
                'published_at' => null,
            ]);

            foreach ($original->items as $item) {
                $copy->items()->create([
                    'term' => $item->term,
                    'name' => $item->name,
                    'amount' => $item->amount,
                    'is_optional' => $item->is_optional,
                ]);
            }

            foreach ($original->schedules as $schedule) {
                $copy->schedules()->create([
                    'term' => $schedule->term,
                    'name' => $schedule->name,
                    'percentage' => $schedule->percentage,
                    'due_date' => $schedule->due_date,
                ]);
            }

            $copy->recalculateTotal();
        });

        return redirect()
            ->route('accountant.fees.structure')
            ->with('success', 'Fee structure duplicated successfully as a draft.');
    }

    /**
     * Archive a fee structure.
     */
    public function archive(int $feeStructure): RedirectResponse
    {
        $structure = $this->schoolStructure($feeStructure);

        if ($structure->status === 'archived') {
            return back()->with('error', 'This fee structure is already archived.');
        }

        $structure->update([
            'status' => 'archived',
        ]);

        return redirect()
            ->route('accountant.fees.structure')
            ->with('success', 'Fee structure archived successfully.');
    }

    /**
     * Publish a fee structure.
     */
    public function publish(FeeStructure $feeStructure): RedirectResponse
    {
        $schoolId = $this->schoolId();

        abort_unless($feeStructure->school_id == $schoolId, 404);

        if ($feeStructure->status === 'archived') {
            return back()->with('error', 'Archived fee structures cannot be published.');
        }

        $feeStructure->recalculateTotal();

        if ((float) $feeStructure->total_amount <= 0) {
            return back()->with('error', 'Add compulsory fee items before publishing.');
        }

        $feeStructure->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()
            ->route('accountant.fees.structure')
            ->with('success', 'Fee structure published successfully.');
    }

    /**
     * Print a fee structure.
     */
    public function print(int $feeStructure): View
    {
        $structure = $this->schoolStructure($feeStructure);

        $school = auth()->user()->school;

        return $this->render('accountant.fees.structure.print', [
            'structure' => $structure,
            'school' => [
                'name' => $school?->name ?? config('app.name'),
            ],
        ]);
    }

    /**
     * Export fee structures and their individual items as CSV.
     */
    public function export()
    {
        $schoolId = $this->schoolId();

        $structures = FeeStructure::query()
            ->where('school_id', $schoolId)
            ->with(['items', 'schedules'])
            ->orderByDesc('academic_year')
            ->orderBy('grade')
            ->get();

        $filename = 'fee-structures-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($structures) {
            $file = fopen('php://output', 'w');

            // CSV headings.
            fputcsv($file, [
                'Structure',
                'Academic Year',
                'Grade',
                'Stream',
                'Student Category',
                'Term',
                'Fee Item',
                'Fee Type',
                'Amount',
                'Compulsory Annual Total',
                'Status',
            ]);

            foreach ($structures as $structure) {
                foreach ($structure->items as $item) {
                    fputcsv($file, [
                        $structure->name,
                        $structure->academic_year,
                        $structure->grade,
                        $structure->stream,
                        $structure->student_category,
                        $item->term,
                        $item->name,
                        $item->is_optional ? 'Optional' : 'Compulsory',
                        $item->amount,
                        $structure->total_amount,
                        $structure->status,
                    ]);
                }
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * Display student fee statements placeholder.
     */
    public function statements(): View
    {
        return $this->placeholder(
            'Student Fee Statements',
            'Generate and print fee statements for individual learners.',
            'bi-people'
        );
    }


    /**
 * Resolve the fee report view for the active dashboard.
 */
private function feeReportView(string $page): string
{
    $dashboard = match (true) {
        request()->routeIs('admin.*') => 'admin',
        request()->routeIs('reception.*') => 'reception',
        request()->routeIs('accountant.*') => 'accountant',
        default => abort(404, 'Unknown dashboard context.'),
    };

    return "{$dashboard}.fees.{$page}";
}
    /**
     * Display learner fee balances.
     */
    public function balances(Request $request): View
    {
        $schoolId = $this->schoolId();

        $assignments = StudentFeeAssignment::query()
            ->where('school_id', $schoolId)
            ->with(['student', 'feeStructure', 'payments']);

        if ($request->filled('academic_year')) {
            $assignments->where('academic_year', $request->academic_year);
        }

        if ($request->filled('term')) {
            $assignments->where('term', $request->term);
        }

        if ($request->filled('grade')) {
            $assignments->whereHas('student', function ($query) use ($request) {
                $query->where('grade', $request->grade);
            });
        }

        if ($request->filled('stream')) {
            $assignments->whereHas('student', function ($query) use ($request) {
                $query->where('stream', $request->stream);
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $assignments->whereHas('student', function ($query) use ($search) {
                $query->where(function ($studentQuery) use ($search) {
                    $studentQuery
                        ->where('admission_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        $totalFees = (clone $assignments)->sum('total_amount');
        $outstandingBalance = (clone $assignments)->sum('balance_amount');

        $assignmentIds = (clone $assignments)
            ->select('student_fee_assignments.id');

        $paymentModes = FeePayment::query()
            ->where('school_id', $schoolId)
            ->whereIn('student_fee_assignment_id', $assignmentIds)
            ->selectRaw('payment_method, SUM(amount_paid) as total')
            ->groupBy('payment_method')
            ->get();

        $amountPaid = FeePayment::query()
            ->where('school_id', $schoolId)
            ->whereIn('student_fee_assignment_id', $assignmentIds)
            ->sum('amount_paid');

        $feeBalances = (clone $assignments)
            ->orderByDesc('academic_year')
            ->orderBy('term')
            ->paginate(15)
            ->withQueryString();

        $academicYears = StudentFeeAssignment::query()
            ->where('school_id', $schoolId)
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        $terms = StudentFeeAssignment::query()
            ->where('school_id', $schoolId)
            ->select('term')
            ->distinct()
            ->orderBy('term')
            ->pluck('term');

        $grades = Student::query()
            ->where('school_id', $schoolId)
            ->whereNotNull('grade')
            ->select('grade')
            ->distinct()
            ->orderBy('grade')
            ->pluck('grade');

        $streams = Student::query()
            ->where('school_id', $schoolId)
            ->whereNotNull('stream')
            ->select('stream')
            ->distinct()
            ->orderBy('stream')
            ->pluck('stream');

        return $this->render($this->feeReportView('balances'), [
            'feeBalances' => $feeBalances,
            'academicYears' => $academicYears,
            'terms' => $terms,
            'grades' => $grades,
            'streams' => $streams,
            'paymentModes' => $paymentModes,
            'stats' => [
                'total_fees' => (float) $totalFees,
                'amount_paid' => (float) $amountPaid,
                'outstanding' => (float) $outstandingBalance,
            ],
        ]);
    }

    /**
     * Display outstanding fees and collection progress.
     */
  
public function outstanding(Request $request): View
{
    $schoolId = $this->schoolId();

    $assignments = StudentFeeAssignment::query()
        ->where('school_id', $schoolId)
        ->with(['student', 'feeStructure', 'payments']);

    if ($request->filled('grade')) {
        $assignments->whereHas('student', function ($query) use ($request) {
            $query->where('grade', $request->grade);
        });
    }

    if ($request->filled('academic_year')) {
        $assignments->where('academic_year', $request->academic_year);
    }

    if ($request->filled('term')) {
        $assignments->where('term', $request->term);
    }

    if ($request->filled('stream')) {
        $assignments->whereHas('student', function ($query) use ($request) {
            $query->where('stream', $request->stream);
        });
    }

    if ($request->filled('search')) {
        $search = trim($request->search);

        $assignments->whereHas('student', function ($query) use ($search) {
            $query->where(function ($studentQuery) use ($search) {
                $studentQuery
                    ->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        });
    }

    $assignmentIds = (clone $assignments)
        ->select('student_fee_assignments.id');

    // Assignments are created using compulsory fee totals only.
    $totalAssigned = (float) (clone $assignments)->sum('total_amount');

    // Use the stored assignment balance.
    // Do not subtract payments a second time.
    $totalOutstanding = (float) (clone $assignments)->sum('balance_amount');

    $amountCollected = max(0, $totalAssigned - $totalOutstanding);

    $collectionRate = $totalAssigned > 0
        ? ($amountCollected / $totalAssigned) * 100
        : 0;

    $outstandingRate = $totalAssigned > 0
        ? ($totalOutstanding / $totalAssigned) * 100
        : 0;

    $learnersWithBalance = (clone $assignments)
        ->where('balance_amount', '>', 0)
        ->distinct()
        ->count('student_id');

    // Compulsory fee category totals only.
    $categoryRows = DB::table('student_fee_assignments as sfa')
        ->join('fee_items', function ($join) {
            $join->on('fee_items.fee_structure_id', '=', 'sfa.fee_structure_id')
                ->on('fee_items.term', '=', 'sfa.term');
        })
        ->where('sfa.school_id', $schoolId)
        ->where('fee_items.is_optional', false)
        ->whereIn('sfa.id', clone $assignmentIds)
        ->select('fee_items.name')
        ->selectRaw('SUM(fee_items.amount) as total')
        ->groupBy('fee_items.name')
        ->get();

    $feeCategories = [
        'tuition' => 0,
        'transport' => 0,
        'food' => 0,
        'remedial' => 0,
    ];

    foreach ($categoryRows as $item) {
        $name = strtolower(trim($item->name));

        if (in_array($name, ['tution', 'tuition', 'tuition fee'])) {
            $feeCategories['tuition'] += (float) $item->total;
        } elseif (str_contains($name, 'transport')) {
            $feeCategories['transport'] += (float) $item->total;
        } elseif (str_contains($name, 'food')) {
            $feeCategories['food'] += (float) $item->total;
        } elseif (
            str_contains($name, 'remedial') ||
            str_contains($name, 'remedy')
        ) {
            $feeCategories['remedial'] += (float) $item->total;
        }
    }

    $feeBalances = (clone $assignments)
        ->where('balance_amount', '>', 0)
        ->orderByDesc('balance_amount')
        ->paginate(15)
        ->withQueryString();

    $academicYears = StudentFeeAssignment::where('school_id', $schoolId)
        ->select('academic_year')
        ->distinct()
        ->orderByDesc('academic_year')
        ->pluck('academic_year');

    $terms = StudentFeeAssignment::where('school_id', $schoolId)
        ->select('term')
        ->distinct()
        ->orderBy('term')
        ->pluck('term');

    $grades = Student::where('school_id', $schoolId)
        ->whereNotNull('grade')
        ->select('grade')
        ->distinct()
        ->orderBy('grade')
        ->pluck('grade');

    $streams = Student::where('school_id', $schoolId)
        ->whereNotNull('stream')
        ->select('stream')
        ->distinct()
        ->orderBy('stream')
        ->pluck('stream');

    return $this->render($this->feeReportView('outstanding'), [
        'feeBalances' => $feeBalances,
        'academicYears' => $academicYears,
        'terms' => $terms,
        'grades' => $grades,
        'streams' => $streams,
        'feeCategories' => $feeCategories,
        'collectionRate' => round($collectionRate, 1),
        'outstandingRate' => round($outstandingRate, 1),
        'stats' => [
            'total_assigned' => $totalAssigned,
            'amount_collected' => $amountCollected,
            'outstanding' => $totalOutstanding,
            'learners_count' => $learnersWithBalance,
        ],
    ]);
}

    /**
     * Display payment plans.
     */
    public function plans(Request $request): View
    {
        $schoolId = $this->schoolId();

        $query = PaymentPlan::query()
            ->where('school_id', $schoolId)
            ->with([
                'student',
                'feeAssignment',
                'installments',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->whereHas('student', function ($q) use ($search) {
                $q->where(function ($studentQuery) use ($search) {
                    $studentQuery
                        ->where('admission_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('grade')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('grade', $request->grade);
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->where('status', 'active')
                    ->whereHas('installments', function ($q) {
                        $q->where('due_date', '<', today())
                            ->whereColumn('amount_paid', '<', 'amount_due');
                    });
            } else {
                $query->where('status', $request->status);
            }
        }

        $plans = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $baseQuery = PaymentPlan::where('school_id', $schoolId);

        $totalPlans = (clone $baseQuery)->count();

        $activePlans = (clone $baseQuery)
            ->where('status', 'active')
            ->count();

        $completedPlans = (clone $baseQuery)
            ->where('status', 'completed')
            ->count();

        $overduePlans = (clone $baseQuery)
            ->where('status', 'active')
            ->whereHas('installments', function ($q) {
                $q->where('due_date', '<', today())
                    ->whereColumn('amount_paid', '<', 'amount_due');
            })
            ->count();

        $grades = Student::where('school_id', $schoolId)
            ->whereNotNull('grade')
            ->distinct()
            ->orderBy('grade')
            ->pluck('grade');

        return $this->render('accountant.fees.plans', [
            'plans' => $plans,
            'grades' => $grades,
            'stats' => [
                'total' => $totalPlans,
                'active' => $activePlans,
                'completed' => $completedPlans,
                'overdue' => $overduePlans,
            ],
        ]);
    }

    /**
     * Display learners eligible for fee assignment.
     */
    

/**
 * Display learners eligible for fee assignment.
 */
/**
 * Display learners eligible for fee assignment.
 */
public function assignForm(Request $request, FeeStructure $feeStructure): View
{
    $schoolId = $this->schoolId();

    abort_unless($feeStructure->school_id == $schoolId, 403);

    abort_unless(
        $feeStructure->status === 'published',
        403,
        'Only published fee structures can be assigned.'
    );

    $feeStructure->load('items');

    // Convert "Grade 7" into 7 to match students.grade.
    $structureGrade = $feeStructure->grade;
    $studentGrade = $this->studentGradeValue($structureGrade);

    $termTotals = [
        'Term 1' => $feeStructure->termOneTotal(),
        'Term 2' => $feeStructure->termTwoTotal(),
        'Term 3' => $feeStructure->termThreeTotal(),
    ];

    $optionalTermTotals = $feeStructure->items
        ->where('is_optional', true)
        ->groupBy('term')
        ->map(fn ($items) => (float) $items->sum('amount'))
        ->all();

    $annualOptionalTotal = (float) $feeStructure->items
        ->where('is_optional', true)
        ->sum('amount');

    $applicableTerms = collect($termTotals)
        ->filter(fn ($amount) => $amount > 0)
        ->keys()
        ->values()
        ->all();

    // Only active learners belonging to this exact grade and school.
    $students = Student::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->where('grade', $studentGrade)
        ->orderBy('admission_number')
        ->paginate(50)
        ->withQueryString();

    // Retrieve existing assignments for the displayed learners.
    $assignedTerms = [];

    if ($students->isNotEmpty()) {
        $assignedTerms = StudentFeeAssignment::query()
            ->where('school_id', $schoolId)
            ->where('fee_structure_id', $feeStructure->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->groupBy('student_id')
            ->map(fn ($assignments) => $assignments->pluck('term')->all())
            ->all();
    }

    return view('accountant.fees.structure.assign', [
        'feeStructure' => $feeStructure,
        'students' => $students,
        'termTotals' => $termTotals,
        'optionalTermTotals' => $optionalTermTotals,
        'annualOptionalTotal' => $annualOptionalTotal,
        'applicableTerms' => $applicableTerms,
        'assignedTerms' => $assignedTerms,
    ]);
}

    /**
     * Assign compulsory fees to selected learners.
     */
    

/**
 * Assign compulsory fees to selected learners.
 */

/**
 * Assign compulsory fees to selected learners.
 */
/**
 * Assign compulsory fees to selected learners.
 */
public function assign(Request $request, FeeStructure $feeStructure): RedirectResponse
{
    $schoolId = $this->schoolId();

    abort_unless($feeStructure->school_id == $schoolId, 403);

    abort_unless(
        $feeStructure->status === 'published',
        403,
        'Only published fee structures can be assigned.'
    );

    $validated = $request->validate([
        'student_ids' => ['required', 'array', 'min:1'],
        'student_ids.*' => ['required', 'integer', 'distinct'],
    ]);

    // The fee structure's grade is authoritative.
    $structureGrade = $feeStructure->grade;

    // Convert "Grade 7" into 7 to match students.grade.
    $studentGrade = $this->studentGradeValue($structureGrade);

    $feeStructure->loadMissing('items');

    $termTotals = [
        'Term 1' => $feeStructure->termOneTotal(),
        'Term 2' => $feeStructure->termTwoTotal(),
        'Term 3' => $feeStructure->termThreeTotal(),
    ];

    $applicableTerms = collect($termTotals)
        ->filter(fn ($amount) => $amount > 0)
        ->keys()
        ->values()
        ->all();

    if (empty($applicableTerms)) {
        return back()->withErrors([
            'student_ids' => 'This fee structure has no compulsory fees to assign.',
        ]);
    }

    // Reject learners from another school, another grade, or inactive learners.
    $students = Student::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->where('grade', $studentGrade)
        ->whereIn('id', $validated['student_ids'])
        ->get();

    if ($students->count() !== count($validated['student_ids'])) {
        return back()->withErrors([
            'student_ids' => "Some selected learners are not active learners in {$structureGrade} at this school. No assignments were created.",
        ])->withInput();
    }

    $createdAssignments = 0;
    $assignedStudentIds = [];

    DB::transaction(function () use (
        $students,
        $feeStructure,
        $schoolId,
        $termTotals,
        $applicableTerms,
        &$createdAssignments,
        &$assignedStudentIds
    ) {
        foreach ($students as $student) {
            foreach ($applicableTerms as $term) {

                // Preserve existing parent assignments and payment history.
                $alreadyAssigned = StudentFeeAssignment::query()
                    ->where('school_id', $schoolId)
                    ->where('student_id', $student->id)
                    ->where('fee_structure_id', $feeStructure->id)
                    ->where('term', $term)
                    ->exists();

                if ($alreadyAssigned) {
                    continue;
                }

                $amount = (float) $termTotals[$term];

                $assignment = StudentFeeAssignment::create([
                    'school_id' => $schoolId,
                    'student_id' => $student->id,
                    'fee_structure_id' => $feeStructure->id,
                    'academic_year' => $feeStructure->academic_year,
                    'term' => $term,
                    'total_amount' => $amount,
                    'balance_amount' => $amount,
                    'status' => 'unpaid',
                ]);

                // Only compulsory fee items are assigned automatically.
                $feeItems = $feeStructure->items()
                    ->where('term', $term)
                    ->where('is_optional', false)
                    ->get();

                foreach ($feeItems as $feeItem) {
                    $itemAmount = round((float) $feeItem->amount, 2);

                    if ($itemAmount <= 0) {
                        continue;
                    }

                    StudentFeeItemAssignment::create([
                        'student_fee_assignment_id' => $assignment->id,
                        'fee_item_id' => $feeItem->id,
                        'amount_charged' => $itemAmount,
                        'amount_paid' => 0,
                        'balance_amount' => $itemAmount,
                    ]);
                }

                $createdAssignments++;

                $assignedStudentIds[$student->id] = true;
            }
        }
    });

    if ($createdAssignments === 0) {
        return back()->withErrors([
            'student_ids' => 'All selected learners already have these fee assignments.',
        ]);
    }

    return redirect()
        ->route('accountant.fees.structure.assign', $feeStructure->id)
        ->with(
            'success',
            $createdAssignments . ' term fee assignment(s) created for '
            . count($assignedStudentIds) . ' learner(s) in '
            . $structureGrade . '.'
        );
}

}
