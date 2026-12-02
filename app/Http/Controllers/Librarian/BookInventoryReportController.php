<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use App\Exports\BookInventoryExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class BookInventoryReportController extends Controller
{
    private function schoolId(): int
    {
        return (int) auth()->user()->school_id;
    }

    public function index(Request $request)
    {
        $schoolId = $this->schoolId();

        // Overall inventory statistics
        $baseQuery = Book::where('school_id', $schoolId);

        $totalBooks = (clone $baseQuery)->count();

        $totalCopies = (clone $baseQuery)->sum('total_copies');

        $availableCopies = (clone $baseQuery)->sum('available_copies');

        $issuedCopies = max(0, $totalCopies - $availableCopies);

        $inactiveTitles = (clone $baseQuery)
            ->where('is_active', false)
            ->count();

        // Inventory report records
        $query = Book::with([
            'category',
            'author',
            'publisher',
        ])->where('school_id', $schoolId);

        // Search by title, ISBN, author or category
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('author', function ($authorQuery) use ($search) {
                        $authorQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by inventory status
        if ($request->status === 'available') {
            $query->where('available_copies', '>', 0)
                ->where('is_active', true);
        } elseif ($request->status === 'out_of_stock') {
            $query->where('available_copies', '<=', 0)
                ->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $books = $query
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        // Categories belonging to this school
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
     * Export the filtered inventory to Excel.
     */
    public function exportExcel(Request $request)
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
     * Export the filtered inventory to PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Book::with([
            'category',
            'author',
            'publisher',
        ])->where('school_id', $this->schoolId());

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('author', function ($authorQuery) use ($search) {
                        $authorQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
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

        $books = $query->orderBy('title')->get();
        $school = auth()->user()->school;
        $generatedAt = now();

        $pdf = Pdf::loadView(
            'librarian.reports.inventory-pdf',
            compact('books', 'school', 'generatedAt')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'book-inventory-' . now()->format('Y-m-d') . '.pdf'
        );
    }

}
