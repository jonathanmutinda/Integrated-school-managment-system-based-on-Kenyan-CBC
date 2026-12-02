<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\FeePaymentAllocation;
use App\Models\Student;
use App\Models\StudentFeeAssignment;
use App\Models\StudentFeeItemAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FeePaymentController extends Controller
{
    private const METHODS = [
        'cash',
        'mpesa',
        'bank',
    ];

    /**
     * Display the payment entry page.
     */
    public function create()
{
    $schoolId = auth()->user()->school_id;

    $students = Student::where('school_id', $schoolId)
        ->where('is_active', true)
        ->orderBy('first_name')
        ->orderBy('last_name')
        ->get()
        ->map(function ($student) {
            return [
                'id' => $student->id,
                'label' => $student->admission_number . ' — ' .
                    trim($student->first_name . ' ' .
                        $student->middle_name . ' ' .
                        $student->last_name),
            ];
        });

    $view = request()->routeIs('admin.fee-payments.*')
    ? 'admin.fees.create'
    : 'reception.fees.create';

return view($view, [
    'students' => $students,
    'methods' => self::METHODS,
]);
}

    /**
     * Search students by admission number or name.
     */
    public function searchStudents(Request $request): JsonResponse
    {
        $schoolId = auth()->user()->school_id;

        $search = trim($request->get('q', ''));

        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->where(function ($query) use ($search) {
                $query->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orderBy('first_name')
            ->limit(15)
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => trim(
                        $student->first_name . ' ' .
                        $student->middle_name . ' ' .
                        $student->last_name
                    ),
                    'admission_number' => $student->admission_number,
                    'grade' => $student->grade,
                    'stream' => $student->stream,
                ];
            });

        return response()->json($students);
    }

    /**
     * Return a student's fee assignments and fee-item balances.
     */
    
/**
 * Return a student's fee assignments and fee-item balances.
 */

public function studentAssignments(Request $request, int $student): JsonResponse
{
    $schoolId = (int) auth()->user()->school_id;

    $studentRecord = Student::where('school_id', $schoolId)
        ->where('is_active', true)
        ->findOrFail($student);

    // Load this learner's fee assignments and their fee structures.
    // Academic year is obtained from fee_structures.
    $allAssignments = StudentFeeAssignment::where('school_id', $schoolId)
        ->where('student_id', $studentRecord->id)
        ->with('feeStructure')
        ->get()
        ->filter(fn ($assignment) => $assignment->feeStructure !== null);

    // Build the available academic years and terms from actual assignments.
    $periods = $allAssignments
        ->groupBy(fn ($assignment) => (string) $assignment->feeStructure->academic_year)
        ->map(function ($yearAssignments, $year) {
            $terms = $yearAssignments
                ->pluck('term')
                ->filter()
                ->unique()
                ->sortBy(function ($term) {
                    preg_match('/(\d+)/', (string) $term, $matches);

                    return isset($matches[1])
                        ? (int) $matches[1]
                        : 999;
                })
                ->values();

            return [
                'academic_year' => $year,
                'terms' => $terms,
            ];
        })
        ->sortKeysDesc()
        ->values();

    // The receptionist selects the academic year and term.
    $selectedYear = trim((string) $request->query('academic_year', ''));
    $selectedTerm = trim((string) $request->query('term', ''));

    $items = [];

    // Only load fee items after a valid period has been selected.
    if ($selectedYear !== '' && $selectedTerm !== '') {

        $validPeriod = $periods->contains(function ($period) use ($selectedYear, $selectedTerm) {
            return (string) $period['academic_year'] === $selectedYear
                && $period['terms']->contains($selectedTerm);
        });

        if (!$validPeriod) {
            return response()->json([
                'error' => 'The selected academic year or term is not available for this student.',
            ], 422);
        }

        $selectedAssignments = $allAssignments
            ->filter(function ($assignment) use ($selectedYear, $selectedTerm) {
                return (string) $assignment->feeStructure->academic_year === $selectedYear
                    && (string) $assignment->term === $selectedTerm;
            });

        $selectedAssignments->load('feeItemAssignments.feeItem');

        foreach ($selectedAssignments as $assignment) {
            foreach ($assignment->feeItemAssignments as $itemAssignment) {

                if ((float) $itemAssignment->balance_amount <= 0) {
                    continue;
                }

                $items[] = [
                    'id' => $itemAssignment->id,
                    'student_fee_assignment_id' => $assignment->id,
                    'item_name' => $itemAssignment->feeItem->name ?? 'Fee item',
                    'total_amount' => (float) $itemAssignment->amount_charged,
                    'paid_amount' => (float) $itemAssignment->amount_paid,
                    'balance_amount' => (float) $itemAssignment->balance_amount,
                    'academic_year' => $assignment->feeStructure->academic_year,
                    'term' => $assignment->term,
                ];
            }
        }
    }

    return response()->json([
        'student' => [
            'id' => $studentRecord->id,
            'name' => trim(
                $studentRecord->first_name . ' ' .
                $studentRecord->middle_name . ' ' .
                $studentRecord->last_name
            ),
            'admission_number' => $studentRecord->admission_number,
            'grade' => $studentRecord->grade,
            'stream' => $studentRecord->stream,
        ],
        'periods' => $periods,
        'academic_year' => $selectedYear ?: null,
        'term' => $selectedTerm ?: null,
        'items' => $items,
    ]);
}


    /**
     * Record one payment with multiple fee-item allocations.
     *
     * Expected allocations format:
     *
     * allocations[fee_item_assignment_id] = amount
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'payment_method' => [
                'required',
                Rule::in(self::METHODS),
            ],
            'transaction_reference' => [
                'nullable',
                'string',
                'max:100',
                'required_if:payment_method,mpesa,bank',
            ],
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*' => [
                'required',
                'numeric',
                'min:0.01',
                'max:10000000',
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $schoolId = auth()->user()->school_id;
        $userId = auth()->id();

        $totalAmount = collect($data['allocations'])
            ->sum(fn ($amount) => (float) $amount);

        if ($totalAmount <= 0) {
            throw ValidationException::withMessages([
                'allocations' => 'Enter a valid payment amount.',
            ]);
        }

        $payment = DB::transaction(function () use (
            $data,
            $schoolId,
            $userId,
            $totalAmount
        ) {
            $student = Student::where('school_id', $schoolId)
                ->where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($data['student_id']);

            $allocationIds = array_map(
                'intval',
                array_keys($data['allocations'])
            );

            $itemAssignments = StudentFeeItemAssignment::whereIn(
                'id',
                $allocationIds
            )
                ->with('feeAssignment')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($itemAssignments->count() !== count($allocationIds)) {
                throw ValidationException::withMessages([
                    'allocations' => 'One or more selected fee items could not be found.',
                ]);
            }

            $parentAssignmentIds = [];
            $validatedAllocations = [];

            foreach ($data['allocations'] as $itemId => $amount) {
                $itemAssignment = $itemAssignments->get((int) $itemId);

                if (
                    !$itemAssignment ||
                    !$itemAssignment->feeAssignment ||
                    $itemAssignment->feeAssignment->school_id != $schoolId ||
                    $itemAssignment->feeAssignment->student_id != $student->id
                ) {
                    throw ValidationException::withMessages([
                        'allocations' => 'A selected fee item does not belong to this student.',
                    ]);
                }

                $amount = round((float) $amount, 2);
                $balance = round((float) $itemAssignment->balance_amount, 2);

                if ($amount > $balance) {
                    throw ValidationException::withMessages([
                        'allocations' => 'A payment allocation cannot exceed the outstanding balance of its fee item.',
                    ]);
                }

                $parentAssignmentIds[] = $itemAssignment->student_fee_assignment_id;

                $validatedAllocations[] = [
                    'item' => $itemAssignment,
                    'amount' => $amount,
                ];
            }

            $parentAssignmentIds = array_unique($parentAssignmentIds);

            $parentAssignments = StudentFeeAssignment::whereIn(
                'id',
                $parentAssignmentIds
            )
                ->where('school_id', $schoolId)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($parentAssignments->count() !== count($parentAssignmentIds)) {
                throw ValidationException::withMessages([
                    'allocations' => 'The selected fee assignments are invalid.',
                ]);
            }

            $receiptNumber = 'RCT-' . $schoolId . '-' .
                now()->format('YmdHis') . '-' .
                strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

            $firstAssignment = $parentAssignments->first();

            $payment = new FeePayment();

           $payment->forceFill([
    'school_id' => $schoolId,
    'student_id' => $student->id,
    'student_fee_assignment_id' => $firstAssignment->id,
    'school_class_id' => $student->school_class_id ?? null,
    'fee_type' => 'Multiple fee items',
    'amount_due' => $totalAmount,
    'amount_paid' => $totalAmount,
    'payment_date' => $data['payment_date'],
    'payment_method' => $data['payment_method'],
    'transaction_reference' => $data['transaction_reference'] ?? null,
    'receipt_number' => $receiptNumber,
    'recorded_by' => $userId,
]);

$payment->save();

            foreach ($validatedAllocations as $allocation) {
                $itemAssignment = $allocation['item'];
                $amount = $allocation['amount'];

                FeePaymentAllocation::create([
                    'fee_payment_id' => $payment->id,
                    'student_fee_item_assignment_id' => $itemAssignment->id,
                    'amount_allocated' => $amount,
                ]);

                $itemAssignment->amount_paid =
                    (float) $itemAssignment->amount_paid + $amount;

                $itemAssignment->balance_amount =
                    max(0, (float) $itemAssignment->amount_charged -
                        (float) $itemAssignment->amount_paid);

                $itemAssignment->save();
            }

            foreach ($parentAssignments as $assignment) {
                $assignment->refresh();

                $paidForAssignment = collect($validatedAllocations)
                    ->filter(function ($allocation) use ($assignment) {
                        return $allocation['item']->student_fee_assignment_id
                            == $assignment->id;
                    })
                    ->sum('amount');

                $assignment->balance_amount = max(
                    0,
                    (float) $assignment->balance_amount - $paidForAssignment
                );

                $assignment->status = $assignment->balance_amount <= 0
                    ? 'paid'
                    : 'partial';

                $assignment->save();
            }

            return $payment;
        });

       $receiptRoute = request()->routeIs('admin.fee-payments.store')
         ? 'admin.fee-payments.receipt'
          : 'reception.fees.receipt';

return redirect()
    ->route($receiptRoute, $payment->id)
    ->with(
        'success',
        'Payment of KSh ' . number_format($totalAmount, 2) .
        ' recorded successfully. Receipt ' .
        $payment->receipt_number . ' issued.'
    );
    }

    /**
     * Payment history.
     */
   
public function history(Request $request): View
{
    $search = trim($request->input('search', ''));

    $payments = FeePayment::where('school_id', auth()->user()->school_id)
        ->with([
            'student',
            'recordedBy',
            'itemAllocations.studentFeeItemAssignment.feeItem',
        ])
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('admission_number', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        })
        ->latest('payment_date')
        ->latest('id')
        ->paginate(20)
        ->withQueryString();

    $view = request()->routeIs('admin.fee-payments.history')
        ? 'admin.fees.history'
        : 'reception.fees.history';

    return view($view, compact('payments', 'search'));
}

    /**
     * List receipts.
     */
   public function receipts(): View
{
    $payments = FeePayment::where('school_id', auth()->user()->school_id)
        ->with('student')
        ->latest('payment_date')
        ->paginate(20)
        ->withQueryString();

    return view('reception.fees.receipts', compact('payments'));
}

    /**
     * Show a receipt.
     */
   public function receipt(int $payment): View
{
    $payment = $this->findSchoolPayment($payment);

    return view('reception.fees.receipt', [
        'payment' => $payment,
        'autoPrint' => false,
    ]);
}

    /**
     * Print a receipt.
     */
    public function printReceipt(int $payment): View
    {
        $payment = $this->findSchoolPayment($payment);

        return view('reception.fees.print-receipt', compact('payment'));
    }

    /**
     * Fee balances.
     */
    public function balances(): View
    {
        $assignments = StudentFeeAssignment::where(
            'school_id',
            auth()->user()->school_id
        )
            ->with(['student', 'feeStructure', 'feeItemAssignments.feeItem'])
            ->where('balance_amount', '>', 0)
            ->latest()
            ->paginate(20);

        return view('reception.fees.balances', compact('assignments'));
    }

    /**
     * Retrieve a payment belonging to the authenticated user's school.
     */
    private function findSchoolPayment(int $payment): FeePayment
    {
        return FeePayment::where('school_id', auth()->user()->school_id)
            ->with([
                'student',
                'school',
                'schoolClass',
                'feeAssignment.feeStructure',
                'itemAllocations.studentFeeItemAssignment.feeItem',
            ])
            ->findOrFail($payment);
    }
}
