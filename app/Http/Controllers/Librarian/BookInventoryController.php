<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;

class BookInventoryController extends Controller
{
    private function schoolId(): int
    {
        return (int) auth()->user()->school_id;
    }

    public function index(Request $request)
    {
        $schoolId = $this->schoolId();

        // Base query: only books belonging to this school.
        $baseQuery = Book::where('school_id', $schoolId);

        // Inventory statistics.
        $totalBooks = (clone $baseQuery)->count();

        $totalCopies = (clone $baseQuery)->sum('total_copies');

        $availableCopies = (clone $baseQuery)->sum('available_copies');

        $issuedCopies = max(0, $totalCopies - $availableCopies);

        // Books query with related information.
        $query = Book::with([
            'author',
            'category',
            'publisher',
        ])->where('school_id', $schoolId);

        // Search by title, ISBN, author or category.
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

        // Filter by category.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by active status.
        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $books = $query
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        // Categories belonging to this school.
        $categories = BookCategory::where('school_id', $schoolId)
            ->orderBy('name')
            ->get();

        return view('librarian.inventory.index', compact(
            'books',
            'categories',
            'totalBooks',
            'totalCopies',
            'availableCopies',
            'issuedCopies'
        ));
    }
}
