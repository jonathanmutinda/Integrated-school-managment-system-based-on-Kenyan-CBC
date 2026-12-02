<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentFeeAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeStatementController extends Controller
{
   /**
 * Resolve the fee statement view for the active dashboard.
 */
private function feeStatementView(string $page): string
{
    $dashboard = match (true) {
        request()->routeIs('admin.*') => 'admin',
        request()->routeIs('reception.*') => 'reception',
        request()->routeIs('accountant.*') => 'accountant',
        default => abort(404, 'Unknown dashboard context.'),
    };

   return "{$dashboard}.fees.statements.{$page}";
}

/**
     * Display the student fee statement search page.
     */
    public function index(Request $request): View
    {
        $schoolId = auth()->user()->school_id;

        $query = Student::where('school_id', $schoolId)
            ->with([
                'feeAssignments' => function ($query) use ($schoolId) {
                    $query->where('school_id', $schoolId);
                },
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        $students = $query
            ->orderBy('admission_number')
            ->paginate(15)
            ->withQueryString();

        $grades = Student::where('school_id', $schoolId)
            ->whereNotNull('grade')
            ->distinct()
            ->orderBy('grade')
            ->pluck('grade');

        $academicYears = StudentFeeAssignment::where('school_id', $schoolId)
            ->whereNotNull('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        return view($this->feeStatementView('index'), compact(
            'students',
            'grades',
            'academicYears'
        ));
    }

    /**
     * Display an individual learner's fee statement.
     */
    public function show(Request $request, int $student): View
    {
        $schoolId = auth()->user()->school_id;

        $learner = Student::where('school_id', $schoolId)
            ->where('id', $student)
            ->firstOrFail();

        $assignmentsQuery = StudentFeeAssignment::with([
            'feeStructure.items',
            'payments',
        ])
            ->where('school_id', $schoolId)
            ->where('student_id', $learner->id);

        if ($request->filled('academic_year')) {
            $assignmentsQuery->where(
                'academic_year',
                $request->academic_year
            );
        }

        if ($request->filled('term')) {
            $assignmentsQuery->where('term', $request->term);
        }

        $assignments = $assignmentsQuery
            ->orderByDesc('academic_year')
            ->orderBy('term')
            ->get();

        $totalFees = (float) $assignments->sum('total_amount');

        $payments = $assignments
            ->flatMap(function ($assignment) {
                return $assignment->payments;
            })
            ->sortByDesc('payment_date')
            ->values();

        $totalPaid = (float) $payments->sum('amount_paid');

        // Use actual payments to calculate the statement balance.
        $balance = max(0, $totalFees - $totalPaid);

        $feeBreakdown = $assignments->flatMap(function ($assignment) {
            $items = $assignment->feeStructure?->items ?? collect();

            return $items->map(function ($item) use ($assignment) {
                return [
                    'structure' => $assignment->feeStructure?->name ?? 'Fee Structure',
                    'academic_year' => $assignment->academic_year,
                    'term' => $assignment->term,
                    'name' => $item->name ?? $item->description ?? 'Fee Item',
                    'amount' => (float) ($item->amount ?? 0),
                ];
            });
        })->values();

        $academicYears = StudentFeeAssignment::where('school_id', $schoolId)
            ->where('student_id', $learner->id)
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        $terms = StudentFeeAssignment::where('school_id', $schoolId)
            ->where('student_id', $learner->id)
            ->when($request->filled('academic_year'), function ($query) use ($request) {
                $query->where('academic_year', $request->academic_year);
            })
            ->distinct()
            ->orderBy('term')
            ->pluck('term');

        return view($this->feeStatementView('show'), compact(
            'learner',
            'assignments',
            'payments',
            'totalFees',
            'totalPaid',
            'balance',
            'feeBreakdown',
            'academicYears',
            'terms'
        ));
    }

    /**
     * Display a print-friendly student fee statement.
     */
    public function print(Request $request, int $student): View
    {
        $schoolId = auth()->user()->school_id;

        $learner = Student::where('school_id', $schoolId)
            ->where('id', $student)
            ->firstOrFail();

        $assignmentsQuery = StudentFeeAssignment::with([
            'feeStructure.items',
            'payments',
        ])
            ->where('school_id', $schoolId)
            ->where('student_id', $learner->id);

        if ($request->filled('academic_year')) {
            $assignmentsQuery->where(
                'academic_year',
                $request->academic_year
            );
        }

        if ($request->filled('term')) {
            $assignmentsQuery->where('term', $request->term);
        }

        $assignments = $assignmentsQuery->get();

        $totalFees = (float) $assignments->sum('total_amount');

        $payments = $assignments
            ->flatMap(fn ($assignment) => $assignment->payments)
            ->sortBy('payment_date')
            ->values();

        $totalPaid = (float) $payments->sum('amount_paid');
        $balance = max(0, $totalFees - $totalPaid);

        $school = auth()->user()->school;

        return view('accountant.fees.statements.print', compact(
            'learner',
            'assignments',
            'payments',
            'totalFees',
            'totalPaid',
            'balance',
            'school'
        ));
    }
}
