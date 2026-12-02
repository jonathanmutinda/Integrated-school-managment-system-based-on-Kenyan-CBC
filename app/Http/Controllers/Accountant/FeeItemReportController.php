<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\FeeItem;
use App\Models\StudentFeeAssignment;
use App\Models\StudentFeeItemAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\View\View;

class FeeItemReportController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'Your account is not linked to a school.');

        return (int) $schoolId;
    }

    /**
 * Resolve the fee item report view for the active dashboard.
 */
private function feeReportView(string $page): string
{
    $dashboard = match (true) {
        request()->routeIs('admin.*') => 'admin',
        request()->routeIs('reception.*') => 'reception',
        request()->routeIs('accountant.*') => 'accountant',
        default => abort(404, 'Unknown dashboard context.'),
    };

    return "{$dashboard}.fees.items.{$page}";
}

    /**
     * Category names supported by the report.
     */
    private function categoryLabels(): array
    {
        return [
            'tuition' => 'Tuition Fee',
            'transport' => 'Transport',
            'food' => 'Food',
            'remedial' => 'Remedial',
        ];
    }

    /**
     * Apply category matching to fee item names.
     * This handles spelling and capitalization differences
     * in existing fee_items records.
     */
    private function applyCategoryFilter(
        Builder $query,
        string $category
    ): Builder {
        return $query->whereHas('feeItem', function ($itemQuery) use ($category) {
            $itemQuery->where(function ($nameQuery) use ($category) {
                switch ($category) {
                    case 'tuition':
                        $nameQuery->whereIn(
                            \Illuminate\Support\Facades\DB::raw('LOWER(TRIM(name))'),
                            ['tuition', 'tution', 'tuition fee', 'tution fee']
                        );
                        break;

                    case 'transport':
                        $nameQuery->whereRaw(
                            "LOWER(name) LIKE ?",
                            ['%transport%']
                        );
                        break;

                    case 'food':
                        $nameQuery->whereRaw(
                            "LOWER(name) LIKE ?",
                            ['%food%']
                        );
                        break;

                    case 'remedial':
                        $nameQuery->whereIn(
                            \Illuminate\Support\Facades\DB::raw('LOWER(TRIM(name))'),
                            [
                                'remedial',
                                'remedials',
                                'remendis',
                                'remedy',
                            ]
                        );
                        break;

                    default:
                        abort(404, 'Fee category not found.');
                }
            });
        });
    }

    /**
     * Get the grades that actually have item assignments
     * in the selected category.
     */
   /**
 * Get available grades directly from active students
 * belonging to the authenticated school.
 */
private function categoryGrades(int $schoolId, string $category)
{
    return \Illuminate\Support\Facades\DB::table('students')
        ->where('school_id', $schoolId)
        ->where('is_active', 1)
        ->whereNotNull('grade')
        ->where('grade', '<>', '')
        ->select('grade')
        ->distinct()
        ->orderBy('grade')
        ->pluck('grade')
        ->map(function ($grade) {
            $grade = trim((string) $grade);

            return preg_match('/^Grade\s+/i', $grade)
                ? $grade
                : 'Grade ' . $grade;
        });
}
    /**
     * Apply the filters shared by the category report.
     */
    private function applyReportFilters(
        Builder $query,
        Request $request,
        int $schoolId,
        string $category
    ): Builder {
        $query->whereHas('feeAssignment', function ($assignmentQuery) use (
            $request,
            $schoolId
        ) {
            $assignmentQuery->where('school_id', $schoolId);

            if ($request->filled('academic_year')) {
                $assignmentQuery->where(
                    'academic_year',
                    $request->academic_year
                );
            }

            if ($request->filled('term')) {
                $assignmentQuery->where(
                    'term',
                    $request->term
                );
            }

            $assignmentQuery->whereHas('student', function ($studentQuery) use ($request) {
                if ($request->filled('grade')) {
    $selectedGrade = trim($request->grade);
    $numericGrade = preg_replace('/^Grade\s*/i', '', $selectedGrade);

    $studentQuery->where(function ($query) use ($selectedGrade, $numericGrade) {
        $query->where('grade', $selectedGrade)
            ->orWhere('grade', $numericGrade);
    });
}
                if ($request->filled('stream')) {
                    $studentQuery->where('stream', $request->stream);
                }

                $studentQuery->where('is_active', true);

                if ($request->filled('search')) {
                    $search = trim($request->search);

                    $studentQuery->where(function ($searchQuery) use ($search) {
                        $searchQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('admission_number', 'like', "%{$search}%");
                    });
                }
            });
        });

        if ($request->filled('term')) {
            $query->whereHas('feeItem', function ($itemQuery) use ($request) {
                $itemQuery->where('term', $request->term);
            });
        }

        return $this->applyCategoryFilter($query, $category);
    }

    /**
     * Display learners assigned to a category.
     *
     * The report aggregates matching fee items across
     * different fee structures and terms.
     */
   
private function buildCategoryReport(
    Request $request,
    string $category,
    bool $printMode = false
): View {
    abort_unless(
        array_key_exists($category, $this->categoryLabels()),
        404,
        'Fee category not found.'
    );

    $schoolId = $this->schoolId();

    $categoryLabel = $this->categoryLabels()[$category];

    // Get all available grades from active students in this school.
    $grades = $this->categoryGrades($schoolId, $category);

    $selectedGrade = $request->input('grade');

    $learners = collect();

    if ($selectedGrade) {

        /*
         * STEP 1:
         * Get all active students in the selected grade.
         */
        $numericGrade = preg_replace('/^Grade\s*/i', '', trim($selectedGrade));

$studentsQuery = Student::query()
    ->where('school_id', $schoolId)
    ->where('is_active', true)
    ->where(function ($query) use ($selectedGrade, $numericGrade) {
        $query->where('grade', $selectedGrade)
            ->orWhere('grade', $numericGrade);
    });

        if ($request->filled('stream')) {
            $studentsQuery->where('stream', $request->stream);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $studentsQuery->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        $students = $studentsQuery
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        /*
         * STEP 2:
         * Get actual allocations for the selected category.
         *
         * Only real fee-item assignments are included.
         * Optional items are included in their own category.
         */
        $assignmentQuery = StudentFeeItemAssignment::query()
            ->with([
                'feeItem.feeStructure',
                'feeAssignment.student',
            ]);

        $this->applyReportFilters(
            $assignmentQuery,
            $request,
            $schoolId,
            $category
        );

        $itemAssignments = $assignmentQuery->get();

        /*
         * STEP 3:
         * Group allocations by student ID.
         */
        $assignmentsByStudent = $itemAssignments
            ->filter(function ($assignment) {
                return $assignment->feeAssignment
                    && $assignment->feeAssignment->student;
            })
            ->groupBy(function ($assignment) {
                return $assignment->feeAssignment->student->id;
            });

        /*
         * STEP 4:
         * Include every active student.
         * Students without allocations receive zero values.
         */
        $learners = $students->map(function ($student) use (
            $assignmentsByStudent
        ) {
            $studentItems = $assignmentsByStudent->get(
                $student->id,
                collect()
            );

            $charged = (float) $studentItems->sum(
                fn ($item) => (float) $item->amount_charged
            );

            $paid = (float) $studentItems->sum(
                fn ($item) => (float) $item->amount_paid
            );

            $balance = (float) $studentItems->sum(
                fn ($item) => (float) $item->balance_amount
            );

            return (object) [
                'student' => $student,
                'amount_charged' => $charged,
                'amount_paid' => $paid,
                'balance_amount' => $balance,
                'items' => $studentItems,
            ];
        })->values();
    }

    /*
     * STEP 5:
     * Calculate totals from actual allocations only.
     * Students without allocations do not inflate totals.
     */
    $totals = [
        'charged' => $learners->sum('amount_charged'),
        'paid' => $learners->sum('amount_paid'),
        'balance' => $learners->sum('balance_amount'),
    ];

   $data = [
    'category' => $category,
    'categoryLabel' => $categoryLabel,
    'grades' => $grades,
    'selectedGrade' => $selectedGrade,
    'learners' => $learners,
    'totals' => $totals,
    'filters' => $request->only([
        'grade',
        'academic_year',
        'term',
        'stream',
        'search',
    ]),
    'printMode' => $printMode,
];

// Use a standalone printable view when printing.
if ($printMode) {
    return view('accountant.fees.items.category-report-print', $data);
}

// Use the correct dashboard view for normal reports.
return view($this->feeReportView('category-report'), $data);
}


    /**
     * Display a category report.
     */
    public function category(Request $request, string $category): View
    {
        return $this->buildCategoryReport($request, $category);
    }

    /**
     * Print a category report.
     */
    public function printCategory(
        Request $request,
        string $category
    ): View {
        return $this->buildCategoryReport($request, $category, true);
    }

    /**
     * Display learners assigned to one specific fee item.
     */
    public function index(Request $request, int $feeItem): View
    {
        $schoolId = $this->schoolId();

        $item = FeeItem::whereHas('feeStructure', function ($query) use ($schoolId) {
            $query->where('school_id', $schoolId);
        })->findOrFail($feeItem);

        $rows = StudentFeeItemAssignment::query()
            ->with([
                'feeAssignment.student',
                'feeItem',
            ])
            ->where('fee_item_id', $item->id)
            ->whereHas('feeAssignment', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            });

        $grades = $rows->get()
            ->pluck('feeAssignment.student.grade')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $selectedGrade = $request->input('grade');

        $learners = collect();

        if ($selectedGrade) {
            $learners = StudentFeeItemAssignment::query()
                ->with([
                    'feeAssignment.student',
                ])
                ->where('fee_item_id', $item->id)
                ->whereHas('feeAssignment', function ($query) use (
                    $schoolId,
                    $selectedGrade
                ) {
                    $query->where('school_id', $schoolId)
                        ->whereHas('student', function ($studentQuery) use ($selectedGrade) {
                            $studentQuery
                                ->where('grade', $selectedGrade)
                                ->where('is_active', true);
                        });
                })
                ->get()
                ->map(function ($itemAssignment) {
                    return (object) [
                        'student' => $itemAssignment->feeAssignment->student,
                        'amount_charged' => $itemAssignment->amount_charged,
                        'amount_paid' => $itemAssignment->amount_paid,
                        'balance_amount' => $itemAssignment->balance_amount,
                    ];
                });
        }

       return view($this->feeReportView('report'), compact(
    'item',
    'grades',
    'selectedGrade',
    'learners'
));
    }

    /**
     * Print one specific fee item report.
     */
    public function print(Request $request, int $feeItem): View
    {
        $view = $this->index($request, $feeItem);

        return $view->with('printMode', true);
    }
}
