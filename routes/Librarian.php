<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Librarian\DashboardController;
use App\Http\Controllers\Librarian\BookIssueController;
use App\Http\Controllers\Librarian\BookInventoryController;
use App\Http\Controllers\Librarian\BookCategoryController;
use App\Http\Controllers\Librarian\AuthorController;
use App\Http\Controllers\Librarian\PublisherController;
use App\Http\Controllers\Librarian\StudentMemberController;
use App\Http\Controllers\Librarian\TeacherMemberController;
use App\Http\Controllers\Librarian\BookInventoryReportController;
use App\Http\Controllers\Librarian\LibraryReportController;

Route::middleware(['auth', 'role:librarian'])
    ->prefix('librarian')
    ->name('librarian.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Book Inventory
        Route::get('/inventory', [BookInventoryController::class, 'index'])
            ->name('inventory.index');

        // Book Categories
        Route::get('/categories', [BookCategoryController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/create', [BookCategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [BookCategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category}/edit', [BookCategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category}', [BookCategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [BookCategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // Authors
        Route::get('/authors', [AuthorController::class, 'index'])
            ->name('authors.index');

        Route::get('/authors/create', [AuthorController::class, 'create'])
            ->name('authors.create');

        Route::post('/authors', [AuthorController::class, 'store'])
            ->name('authors.store');

        Route::get('/authors/{author}/edit', [AuthorController::class, 'edit'])
            ->name('authors.edit');

        Route::put('/authors/{author}', [AuthorController::class, 'update'])
            ->name('authors.update');

        Route::get('/authors/{author}', [AuthorController::class, 'show'])
            ->name('authors.show');

        Route::delete('/authors/{author}', [AuthorController::class, 'destroy'])
            ->name('authors.destroy');

        // Publishers
        Route::get('/publishers', [PublisherController::class, 'index'])
            ->name('publishers.index');

        Route::get('/publishers/create', [PublisherController::class, 'create'])
            ->name('publishers.create');

        Route::post('/publishers', [PublisherController::class, 'store'])
            ->name('publishers.store');

        Route::get('/publishers/{publisher}/edit', [PublisherController::class, 'edit'])
            ->name('publishers.edit');

        Route::put('/publishers/{publisher}', [PublisherController::class, 'update'])
            ->name('publishers.update');

        Route::get('/publishers/{publisher}', [PublisherController::class, 'show'])
            ->name('publishers.show');

        Route::delete('/publishers/{publisher}', [PublisherController::class, 'destroy'])
            ->name('publishers.destroy');

        // Book Issues
        Route::get('/books', [BookIssueController::class, 'index'])
            ->name('books.index');

        Route::get('/books/create', [BookIssueController::class, 'create'])
            ->name('books.create');

        Route::post('/books', [BookIssueController::class, 'store'])
            ->name('books.store');

        // Lost and Returned Books
        Route::get('/books/lost', [BookIssueController::class, 'lost'])
            ->name('books.lost');

        Route::get('/books/returned', [BookIssueController::class, 'returned'])
            ->name('books.returned');

        // Return a Book
        Route::post('/books/{bookIssue}/return', [BookIssueController::class, 'returnBook'])
            ->name('books.return');

        // View, Edit and Delete Book Issues
        Route::get('/books/{bookIssue}', [BookIssueController::class, 'show'])
            ->name('books.show');

        Route::get('/books/{bookIssue}/edit', [BookIssueController::class, 'edit'])
            ->name('books.edit');

        Route::put('/books/{bookIssue}', [BookIssueController::class, 'update'])
            ->name('books.update');

        Route::delete('/books/{bookIssue}', [BookIssueController::class, 'destroy'])
            ->name('books.destroy');

            // Library Student Members
Route::get('/members/students', [StudentMemberController::class, 'index'])
    ->name('members.students.index');

    Route::get('/members/teachers', [TeacherMemberController::class, 'index'])
    ->name('members.teachers.index');

   

    // Library Reports
Route::get('/reports/inventory', [LibraryReportController::class, 'inventory'])
    ->name('reports.inventory');

Route::get('/reports/inventory/pdf', [LibraryReportController::class, 'inventoryPdf'])
    ->name('reports.inventory.pdf');

Route::get('/reports/inventory/excel', [LibraryReportController::class, 'inventoryExcel'])
    ->name('reports.inventory.excel');

Route::get('/reports/issued', [LibraryReportController::class, 'issued'])
    ->name('reports.issued');

Route::get('/reports/returned', [LibraryReportController::class, 'returned'])
    ->name('reports.returned');

Route::get('/reports/overdue', [LibraryReportController::class, 'overdue'])
    ->name('reports.overdue');
Route::get('/reports/lost', [LibraryReportController::class, 'lost'])
    ->name('reports.lost');
Route::get('/reports/borrowing-history', [LibraryReportController::class, 'borrowingHistory'])
    ->name('reports.borrowing-history');
    });
