<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookIssue;
use App\Models\Student;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookInventoryExport;

class LibraryReportController extends Controller
{
    private function schoolId(): int
    {
        return (int) auth()->user()->school_id;
    }

    /**
     * Display the Book Inventory Report.
     */
    public function inventory(Request $request)
    {
        $schoolId = $this->schoolId();

        $baseQuery = Book::where('school_id', $schoolId);

        $totalBooks = (clone $baseQuery)->count();
        $totalCopies = (clone $baseQuery)->sum('total_copies');
        $availableCopies = (clone $baseQuery)->sum('available_copies');
        $issuedCopies = max(0, $totalCopies - $availableCopies);

        $inactiveTitles = (clone $baseQuery)
            ->where('is_active', false)
            ->count();

        $query = Book::with(['category', 'author', 'publisher'])
            ->where('school_id', $schoolId);

        $this->filterInventory($query, $request);

        $books = $query->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        $categories = BookCategory::where('school_id', $schoolId)
            ->orderBy('name')
            ->get();

        $school = auth()->user()->school;

        return view('librarian.reports.inventory', compact(
            'books',
            'categories',
            'school',
            'totalBooks',
            'totalCopies',
            'availableCopies',
            'issuedCopies',
            'inactiveTitles'
        ));
    }

    /**
     * Apply inventory filters.
     */
    private function filterInventory($query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('author', fn ($a) =>
                        $a->where('name', 'like', "%{$search}%")
                    )
                    ->orWhereHas('category', fn ($c) =>
                        $c->where('name', 'like', "%{$search}%")
                    );
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status === 'available') {
            $query->where('available_copies', '>', 0)
                ->where('is_active', true);
        } elseif ($request->status === 'out_of_stock') {
            $query->where('available_copies', '<=', 0)
                ->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }
    }

    /**
     * Export inventory to Excel.
     */
    public function inventoryExcel(Request $request)
    {
        return Excel::download(
            new BookInventoryExport(
                $this->schoolId(),
                $request->search,
                $request->category_id,
                $request->status
            ),
            'book-inventory-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export inventory to PDF.
     */
    public function inventoryPdf(Request $request)
    {
        $query = Book::with(['category', 'author', 'publisher'])
            ->where('school_id', $this->schoolId());

        $this->filterInventory($query, $request);

        $books = $query->orderBy('title')->get();
        $school = auth()->user()->school;
        $generatedAt = now();

        return Pdf::loadView(
            'librarian.reports.inventory-pdf',
            compact('books', 'school', 'generatedAt')
        )->setPaper('a4', 'landscape')
            ->download('book-inventory-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Issued Books Report.
     */
    
public function issued(Request $request)
{
    $schoolId = $this->schoolId();

    $query = BookIssue::with([
        'book',
        'student',
        'teacher.user',
    ])
        ->where('school_id', $schoolId)
        ->where('status', 'issued');

    // Search books and borrowers
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->whereHas('book', function ($bookQuery) use ($search) {
                $bookQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orWhereHas('student', function ($studentQuery) use ($search) {
                $studentQuery->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                $teacherQuery->where('employee_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        });
    }

    // Issue date filters
    if ($request->filled('from_date')) {
        $query->whereDate('issued_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('issued_at', '<=', $request->to_date);
    }

    // Summary statistics
    $totalIssued = (clone $query)->count();

    $overdueCount = (clone $query)
        ->whereDate('due_date', '<', today())
        ->count();

    $studentBorrowings = (clone $query)
        ->whereNotNull('student_id')
        ->count();

    $teacherBorrowings = (clone $query)
        ->whereNotNull('teacher_id')
        ->count();

    $issues = $query
        ->latest('issued_at')
        ->paginate(20)
        ->withQueryString();

    $school = auth()->user()->school;

    return view('librarian.reports.issued', compact(
        'issues',
        'school',
        'totalIssued',
        'overdueCount',
        'studentBorrowings',
        'teacherBorrowings'
    ));
}


    /**
     * Returned Books Report.
     */
   public function returned(Request $request)
{
    $schoolId = $this->schoolId();

    $query = BookIssue::with([
        'book',
        'student',
        'teacher.user',
    ])
        ->where('school_id', $schoolId)
        ->where('status', 'returned');

    // Search books and borrowers
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->whereHas('book', function ($bookQuery) use ($search) {
                $bookQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orWhereHas('student', function ($studentQuery) use ($search) {
                $studentQuery->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                $teacherQuery->where('employee_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        });
    }

    // Return date filters
    if ($request->filled('from_date')) {
        $query->whereDate('returned_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('returned_at', '<=', $request->to_date);
    }

    // Summary statistics
    $totalReturned = (clone $query)->count();

    $studentReturns = (clone $query)
        ->whereNotNull('student_id')
        ->count();

    $teacherReturns = (clone $query)
        ->whereNotNull('teacher_id')
        ->count();

    $issues = $query
        ->latest('returned_at')
        ->paginate(20)
        ->withQueryString();

    $school = auth()->user()->school;

    return view('librarian.reports.returned', compact(
        'issues',
        'school',
        'totalReturned',
        'studentReturns',
        'teacherReturns'
    ));
}
    /**
     * Overdue Books Report.
     */
   public function overdue(Request $request)
{
    $schoolId = $this->schoolId();

    $query = BookIssue::with([
        'book',
        'student',
        'teacher.user',
    ])
        ->where('school_id', $schoolId)
        ->where('status', 'issued')
        ->whereDate('due_date', '<', today());

    // Search books and borrowers
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->whereHas('book', function ($bookQuery) use ($search) {
                $bookQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orWhereHas('student', function ($studentQuery) use ($search) {
                $studentQuery->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                $teacherQuery->where('employee_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        });
    }

    // Issue date filters
    if ($request->filled('from_date')) {
        $query->whereDate('issued_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('issued_at', '<=', $request->to_date);
    }

    // Summary statistics
    $totalOverdue = (clone $query)->count();

    $studentOverdue = (clone $query)
        ->whereNotNull('student_id')
        ->count();

    $teacherOverdue = (clone $query)
        ->whereNotNull('teacher_id')
        ->count();

    $issues = $query
        ->orderBy('due_date')
        ->paginate(20)
        ->withQueryString();

    $school = auth()->user()->school;

    return view('librarian.reports.overdue', compact(
        'issues',
        'school',
        'totalOverdue',
        'studentOverdue',
        'teacherOverdue'
    ));
}

    /**
     * Lost Books Report.
     */
   
public function lost(Request $request)
{
    $query = BookIssue::with(['book', 'student', 'teacher.user'])
        ->where('school_id', $this->schoolId())
        ->where('status', 'lost');

    // Search by book, student or teacher
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->whereHas('book', function ($book) use ($search) {
                $book->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orWhereHas('student', function ($student) use ($search) {
                $student->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orWhereHas('teacher', function ($teacher) use ($search) {
                $teacher->where('employee_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    });
            });
        });
    }

    // Lost date filters
    if ($request->filled('from_date')) {
        $query->whereDate('lost_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('lost_at', '<=', $request->to_date);
    }

    // Summary statistics
    $totalLost = (clone $query)->count();

    $studentLost = (clone $query)
        ->whereNotNull('student_id')
        ->count();

    $teacherLost = (clone $query)
        ->whereNotNull('teacher_id')
        ->count();

    // Lost book records
    $issues = $query->latest('lost_at')
        ->paginate(20)
        ->withQueryString();

    return view('librarian.reports.lost', compact(
        'issues',
        'totalLost',
        'studentLost',
        'teacherLost'
    ));
}


    /**
     * Library Members Report.
     */
    public function members(Request $request)
    {
        // To be implemented.
    }

    /**
     * Borrowing History Report.
     */
   
public function borrowingHistory(Request $request)
{
    $query = BookIssue::with(['book', 'student', 'teacher.user'])
        ->where('school_id', $this->schoolId());

    // Search by book, student or teacher
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->whereHas('book', function ($book) use ($search) {
                $book->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orWhereHas('student', function ($student) use ($search) {
                $student->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })
            ->orWhereHas('teacher', function ($teacher) use ($search) {
                $teacher->where('employee_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    });
            });
        });
    }

    // Issue date filters
    if ($request->filled('from_date')) {
        $query->whereDate('issued_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('issued_at', '<=', $request->to_date);
    }

    // Optional status filter
    if ($request->filled('status') &&
        in_array($request->status, ['issued', 'returned', 'lost'], true)) {
        $query->where('status', $request->status);
    }

    // Summary statistics
    $totalBorrowings = (clone $query)->count();

    $currentlyIssued = (clone $query)
        ->where('status', 'issued')
        ->count();

    $returnedBooks = (clone $query)
        ->where('status', 'returned')
        ->count();

    $lostBooks = (clone $query)
        ->where('status', 'lost')
        ->count();

    // Borrowing history records
    $issues = $query->latest('issued_at')
        ->paginate(20)
        ->withQueryString();

    return view('librarian.reports.borrowing-history', compact(
        'issues',
        'totalBorrowings',
        'currentlyIssued',
        'returnedBooks',
        'lostBooks'
    ));
}

    /**
     * Popular Books Report.
     */
    public function popular(Request $request)
    {
        // To be implemented.
    }

    /**
     * Monthly Library Report.
     */
    public function monthly(Request $request)
    {
        // To be implemented.
    }

    /**
     * Library Fines Report.
     */
    public function fines(Request $request)
    {
        // To be implemented.
    }
}
