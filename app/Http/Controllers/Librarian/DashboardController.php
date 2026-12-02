<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookIssue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $schoolId = (int) auth()->user()->school_id;

        // Book statistics
        $totalTitles = Book::where('school_id', $schoolId)->count();

        $totalCopies = Book::where('school_id', $schoolId)
            ->sum('total_copies');

        $availableCopies = Book::where('school_id', $schoolId)
            ->sum('available_copies');

        // Borrowing statistics
        $totalIssued = BookIssue::where('school_id', $schoolId)
            ->where('status', 'issued')
            ->count();

        $totalReturned = BookIssue::where('school_id', $schoolId)
            ->where('status', 'returned')
            ->count();

        $totalOverdue = BookIssue::where('school_id', $schoolId)
            ->where('status', 'issued')
            ->whereDate('due_date', '<', today())
            ->count();

        $totalLost = BookIssue::where('school_id', $schoolId)
            ->where('status', 'lost')
            ->count();

        // Recent borrowing transactions
        $recentTransactions = BookIssue::with([
                'book',
                'student',
                'teacher.user',
            ])
            ->where('school_id', $schoolId)
            ->latest('issued_at')
            ->latest('id')
            ->take(8)
            ->get();

        // Most borrowed books
        $popularBooks = Book::where('school_id', $schoolId)
            ->withCount([
                'issues as borrowings_count' => function ($query) use ($schoolId) {
                    $query->where('school_id', $schoolId);
                },
            ])
            ->having('borrowings_count', '>', 0)
            ->orderByDesc('borrowings_count')
            ->take(5)
            ->get();

        return view('librarian.dashboard', compact(
            'totalTitles',
            'totalCopies',
            'availableCopies',
            'totalIssued',
            'totalReturned',
            'totalOverdue',
            'totalLost',
            'recentTransactions',
            'popularBooks'
        ));
    }
}
