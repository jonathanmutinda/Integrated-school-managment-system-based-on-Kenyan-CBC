<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\StudentFeeAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FeeController extends Controller
{
    /**
     * Display the payment form.
     */
    public function create(): View
    {
        $schoolId = auth()->user()->school_id;

        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get()
            ->map(fn ($student) => [
                'id' => $student->id,
                'label' => $student->admission_number . ' - ' . $student->full_name,
            ]);

        $terms = StudentFeeAssignment::where('school_id', $schoolId)
            ->whereNotNull('term')
            ->distinct()
            ->pluck('term')
            ->values()
            ->all();

        if (empty($terms)) {
            $terms = ['Term 1', 'Term 2', 'Term 3'];
        }

        $methods = ['cash', 'mpesa', 'bank'];

        return view('reception.fees.create', compact(
            'students',
            'terms',
            'methods'
        ));
    }

    /**
     * Search active students belonging to the receptionist's school.
     */
    public function searchStudents(Request $request): JsonResponse
    {
        $schoolId = auth()->user()->school_id;

        $search = trim($request->query('q', ''));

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
     * Return outstanding fee assignments for a selected student.
     */
    public function studentAssignments(int $student): JsonResponse
    {
        $schoolId = auth()->user()->school_id;

        $selectedStudent = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->findOrFail($student);

        $assignments = StudentFeeAssignment::with('feeStructure')
            ->where('school_id', $schoolId)
            ->where('student_id', $selectedStudent->id)
            ->where('balance_amount', '>', 0)
            ->orderBy('academic_year')
            ->orderBy('term')
            ->get()
            ->map(fn ($assignment) => [
                'id' => $assignment->id,
                'structure_name' => $assignment->feeStructure?->name ?? 'School Fees',
                'academic_year' => $assignment->academic_year,
                'term' => $assignment->term,
                'total_amount' => (float) $assignment->total_amount,
                'balance_amount' => (float) $assignment->balance_amount,
                'status' => $assignment->status,
            ]);

        return response()->json([
            'student' => [
                'id' => $selectedStudent->id,
                'name' => $selectedStudent->full_name,
                'admission_number' => $selectedStudent->admission_number,
                'grade' => $selectedStudent->grade,
                'stream' => $selectedStudent->stream,
            ],
            'assignments' => $assignments,
        ]);
    }

    /**
     * Record a payment against an existing fee assignment.
     */
    public function store(Request $request): RedirectResponse
    {
        $schoolId = auth()->user()->school_id;

        $validated = $request->validate([
            'student_id' => ['required', 'integer'],
            'student_fee_assignment_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'in:cash,mpesa,bank'],
            'reference' => [
                'nullable',
                'string',
                'max:100',
                'required_if:method,mpesa,bank',
            ],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $payment = DB::transaction(function () use ($validated, $schoolId) {
            $student = Student::where('school_id', $schoolId)
                ->where('is_active', true)
                ->findOrFail($validated['student_id']);

            $assignment = StudentFeeAssignment::where('school_id', $schoolId)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->findOrFail($validated['student_fee_assignment_id']);

            $amount = (float) $validated['amount'];
            $balance = (float) $assignment->balance_amount;

            if ($amount > $balance) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'The payment cannot exceed the outstanding balance of KSh '
                        . number_format($balance, 2) . '.',
                ]);
            }

            $newBalance = round($balance - $amount, 2);

            $assignment->balance_amount = $newBalance;
            $assignment->status = $newBalance <= 0 ? 'paid' : 'partial';
            $assignment->save();

            $receiptNumber = 'RCT-' . $schoolId . '-'
                . now()->format('Ymd') . '-'
                . strtoupper(Str::random(6));

            return FeePayment::create([
                'school_id' => $schoolId,
                'student_id' => $student->id,
                'student_fee_assignment_id' => $assignment->id,
                'school_class_id' => null,
                'fee_type' => $assignment->feeStructure?->name ?? 'School Fees',
                'amount_due' => $assignment->total_amount,
                'amount_paid' => $amount,
                'payment_date' => $validated['paid_at'],
                'payment_method' => $validated['method'],
                'transaction_reference' => $validated['reference'] ?? null,
                'receipt_number' => $receiptNumber,
            ]);
        });

        return redirect()
            ->route('reception.fees.receipt', $payment->id)
            ->with('success', 'Payment recorded successfully.');
    }


    /**
     * Display all fee payments for the receptionist's school.
     */
  public function history(Request $request): View
{
    $schoolId = auth()->user()->school_id;
    $search = trim($request->input('search', ''));

    $payments = FeePayment::query()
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

    return view('reception.fees.history', compact('payments', 'search'));
}
    /**
     * Display issued receipts for the receptionist's school.
     */
    public function receipts(): View
    {
        $schoolId = auth()->user()->school_id;

        $payments = FeePayment::with(['student', 'schoolClass'])
            ->where('school_id', $schoolId)
            ->whereNotNull('receipt_number')
            ->latest('payment_date')
            ->latest('id')
            ->paginate(15);

        return view('reception.fees.history', compact('payments'));
    }

    /**
     * Display an individual payment receipt.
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
     * Display a receipt ready for printing.
     */
    public function printReceipt(int $payment): View
    {
        $payment = $this->findSchoolPayment($payment);

        return view('reception.fees.receipt', [
            'payment' => $payment,
            'autoPrint' => true,
        ]);
    }
  
/**
 * Display learner fee balances for the receptionist's school.
 */
public function balances(Request $request): View
{
    $schoolId = auth()->user()->school_id;

    abort_if(!$schoolId, 403, 'Your account is not linked to a school.');

    $assignments = StudentFeeAssignment::query()
        ->where('school_id', $schoolId)
        ->with(['student', 'feeStructure', 'payments']);

    // Search by learner name or admission number.
    $assignments->when($request->filled('search'), function ($query) use ($request) {
        $search = trim($request->input('search'));

        $query->whereHas('student', function ($studentQuery) use ($search) {
            $studentQuery->where(function ($q) use ($search) {
                $q->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        });
    });

    // Academic year filter.
    $assignments->when($request->filled('academic_year'), function ($query) use ($request) {
        $query->where('academic_year', $request->input('academic_year'));
    });

    // Term filter.
    $assignments->when($request->filled('term'), function ($query) use ($request) {
        $query->where('term', $request->input('term'));
    });

    // Grade filter.
    $assignments->when($request->filled('grade'), function ($query) use ($request) {
        $grade = $request->input('grade');

        $query->whereHas('student', function ($studentQuery) use ($grade) {
            $studentQuery->where('grade', $grade);
        });
    });

    // Stream filter.
    $assignments->when($request->filled('stream'), function ($query) use ($request) {
        $stream = $request->input('stream');

        $query->whereHas('student', function ($studentQuery) use ($stream) {
            $studentQuery->where('stream', $stream);
        });
    });

    $totalFees = (clone $assignments)->sum('total_amount');

    $outstandingBalance = (clone $assignments)->sum('balance_amount');

    $assignmentIds = (clone $assignments)
        ->select('student_fee_assignments.id');

    $amountPaid = FeePayment::query()
        ->where('school_id', $schoolId)
        ->whereIn('student_fee_assignment_id', $assignmentIds)
        ->sum('amount_paid');

    $feeBalances = (clone $assignments)
        ->orderByDesc('academic_year')
        ->orderBy('term')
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
        ->distinct()
        ->orderBy('grade')
        ->pluck('grade');

    $streams = Student::where('school_id', $schoolId)
        ->whereNotNull('stream')
        ->distinct()
        ->orderBy('stream')
        ->pluck('stream');

    return view('reception.fees.balances', [
        'feeBalances' => $feeBalances,
        'academicYears' => $academicYears,
        'terms' => $terms,
        'grades' => $grades,
        'streams' => $streams,
        'stats' => [
            'total_fees' => (float) $totalFees,
            'amount_paid' => (float) $amountPaid,
            'outstanding' => (float) $outstandingBalance,
        ],
    ]);
}

    /**
     * Find a payment belonging to the logged-in receptionist's school.
     */
    private function findSchoolPayment(int $payment): FeePayment
    {
        return FeePayment::with([
            'student',
            'school',
            'schoolClass',
            'feeAssignment.feeStructure',
        ])
            ->where('school_id', auth()->user()->school_id)
            ->findOrFail($payment);
    }

}