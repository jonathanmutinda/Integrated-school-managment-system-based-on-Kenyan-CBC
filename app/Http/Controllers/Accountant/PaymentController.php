<?php

namespace App\Http\Controllers\Accountant;

use App\Models\FeePayment;
use App\Models\Student;
use App\Models\StudentFeeAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PaymentController extends AccountantController
{
    /**
     * All payments.
     */
   
public function index(Request $request): View
{
    $schoolId = auth()->user()->school_id;
    $search = trim($request->input('search', ''));

    $payments = \App\Models\FeePayment::query()->with([
    'student',
    'schoolClass',
    'recordedBy',
    'itemAllocations.studentFeeItemAssignment.feeItem',
])
        ->with(['student', 'schoolClass'])
        ->where('school_id', $schoolId)
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhere('transaction_reference', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('admission_number', 'like', "%{$search}%");
                    });
            });
        })
        ->latest('payment_date')
        ->latest('id')
        ->paginate(15)
        ->withQueryString();

    return view('accountant.payments.index', compact('payments', 'search'));
}

    /**
     * Display the Record Fee Payment page.
     */
    public function create(): View
    {
        return view('accountant.payments.create');
    }

    /**
     * Search learners within the accountant's school.
     */
    public function searchStudents(Request $request): JsonResponse
    {
        $schoolId = auth()->user()->school_id;

        $search = trim((string) $request->query('q', ''));

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $students = Student::query()
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->where(function ($query) use ($search) {
                $query->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orderBy('first_name')
            ->limit(15)
            ->get();

        return response()->json(
            $students->map(fn ($student) => [
                'id' => $student->id,
                'name' => $student->full_name,
                'admission_number' => $student->admission_number,
                'grade' => $student->grade,
                'stream' => $student->stream,
            ])
        );
    }

    /**
     * Load a learner's outstanding fee assignments.
     */
    public function studentAssignments(int $student): JsonResponse
    {
        $schoolId = auth()->user()->school_id;

        $learner = Student::query()
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->findOrFail($student);

        $assignments = StudentFeeAssignment::query()
            ->with('feeStructure')
            ->where('school_id', $schoolId)
            ->where('student_id', $learner->id)
            ->where('balance_amount', '>', 0)
            ->orderByDesc('academic_year')
            ->orderBy('term')
            ->get()
            ->map(fn ($assignment) => [
                'id' => $assignment->id,
                'structure_name' => $assignment->feeStructure?->name ?? 'Fee Structure',
                'academic_year' => $assignment->academic_year,
                'term' => $assignment->term,
                'total_amount' => (float) $assignment->total_amount,
                'balance_amount' => (float) $assignment->balance_amount,
                'status' => $assignment->status,
            ]);

        return response()->json([
            'student' => [
                'id' => $learner->id,
                'name' => $learner->full_name,
                'admission_number' => $learner->admission_number,
                'grade' => $learner->grade,
                'stream' => $learner->stream,
            ],
            'assignments' => $assignments,
        ]);
    }

    /**
     * Record a payment against a fee assignment.
     */
    public function store(Request $request): RedirectResponse
    {
        $schoolId = auth()->user()->school_id;

        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('school_id', $schoolId),
            ],

            'student_fee_assignment_id' => [
                'required',
                'integer',
                Rule::exists('student_fee_assignments', 'id')
                    ->where('school_id', $schoolId),
            ],

            'amount_paid' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'payment_method' => [
                'required',
                Rule::in(['mpesa', 'bank', 'cash']),
            ],

            'transaction_reference' => [
                'nullable',
                'string',
                'max:255',
                'required_if:payment_method,mpesa,bank',
            ],

            'payment_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ]);

        $payment = DB::transaction(function () use (
            $validated,
            $schoolId
        ) {
            // Lock the assignment to prevent simultaneous payments
            // from using the same outstanding balance.
            $assignment = StudentFeeAssignment::query()
                ->where('school_id', $schoolId)
                ->where('student_id', $validated['student_id'])
                ->whereKey($validated['student_fee_assignment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $student = Student::query()
                ->where('school_id', $schoolId)
                ->findOrFail($validated['student_id']);

            if (!$student->is_active) {
                abort(422, 'This learner is inactive.');
            }

            $amount = round((float) $validated['amount_paid'], 2);
            $balance = round((float) $assignment->balance_amount, 2);

            if ($balance <= 0) {
                abort(422, 'This fee assignment has already been fully paid.');
            }

            if ($amount > $balance) {
                abort(422, 'The payment cannot exceed the outstanding balance of KES '
                    . number_format($balance, 2) . '.');
            }

            $newBalance = round($balance - $amount, 2);

            $assignment->balance_amount = $newBalance;

            $assignment->status = $newBalance <= 0
                ? 'paid'
                : 'partial';

            $assignment->save();

            // Generate a receipt number unique within this school.
            do {
                $receiptNumber = 'RCT-'
                    . $schoolId . '-'
                    . now()->format('Ymd') . '-'
                    . strtoupper(bin2hex(random_bytes(4)));
            } while (
                FeePayment::where('school_id', $schoolId)
                    ->where('receipt_number', $receiptNumber)
                    ->exists()
            );

            return FeePayment::create([
                'school_id' => $schoolId,
                'student_id' => $student->id,
                'student_fee_assignment_id' => $assignment->id,

                // The class relationship is optional in your schema.
                'school_class_id' => null,

                'fee_type' => $assignment->feeStructure?->name
                    ?? 'School Fees',

                'amount_due' => $assignment->total_amount,
                'amount_paid' => $amount,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],

                'transaction_reference' =>
                    $validated['transaction_reference'] ?? null,

                'receipt_number' => $receiptNumber,
            ]);
        });

        return redirect()
            ->route('accountant.payments.receipt', $payment->id)
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Display a payment receipt.
     */
    public function receipt(int $payment): View
    {
        $record = $this->findSchoolPayment($payment);

        return view('accountant.payments.receipt', [
            'payment' => $record,
        ]);
    }

    /**
     * Display the printable payment receipt.
     */
    public function printReceipt(int $payment): View
    {
        $record = $this->findSchoolPayment($payment);

        return view('accountant.payments.receipt-print', [
            'payment' => $record,
        ]);
    }

    /**
     * Find a payment belonging to the authenticated school.
     */
    private function findSchoolPayment(int $payment): FeePayment
    {
        return FeePayment::query()
            ->with([
                'student',
                'feeAssignment.feeStructure',
                'school',
            ])
            ->where('school_id', auth()->user()->school_id)
            ->findOrFail($payment);
    }

    public function verification(): View
    {
        return $this->placeholder(
            'Payment Verification',
            'Verify M-Pesa, bank and cheque payments against statements.',
            'bi-check-circle'
        );
    }

    public function receipts(): View
    {
        return $this->placeholder(
            'Payment Receipts',
            'Search, reprint and email receipts.',
            'bi-receipt'
        );
    }

    public function refunds(): View
    {
        return $this->placeholder(
            'Refunds & Adjustments',
            'Record refunds, reversals and fee adjustments.',
            'bi-arrow-counterclockwise'
        );
    }
}
