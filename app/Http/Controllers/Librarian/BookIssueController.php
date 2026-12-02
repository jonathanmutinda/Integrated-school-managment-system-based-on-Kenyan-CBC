<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookIssueController extends Controller
{
    /**
     * Display all book issue records.
     */
    public function index(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        $issues = BookIssue::where('school_id', $schoolId)
            ->with([
                'book.author',
                'student',
                'teacher.user',
            ])
            ->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        $issuedCount = BookIssue::where('school_id', $schoolId)
            ->where('status', 'issued')
            ->count();

        $returnedCount = BookIssue::where('school_id', $schoolId)
            ->where('status', 'returned')
            ->count();

        $pendingCount = $issuedCount;

        return view('librarian.books.index', compact(
            'issues',
            'issuedCount',
            'returnedCount',
            'pendingCount'
        ));
    }

    /**
     * Mark an issued book as returned.
     */
    public function returnBook(BookIssue $bookIssue)
    {
        $schoolId = auth()->user()->school_id;

        DB::transaction(function () use ($bookIssue, $schoolId) {

            $issue = BookIssue::where('school_id', $schoolId)
                ->whereKey($bookIssue->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($issue->status !== 'issued') {
                throw ValidationException::withMessages([
                    'issue' => 'This book cannot be returned.',
                ]);
            }

            $book = Book::where('school_id', $schoolId)
                ->whereKey($issue->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $issue->update([
                'status' => 'returned',
                'returned_at' => today(),
            ]);

            if ($book->available_copies < $book->total_copies) {
                $book->increment('available_copies');
            }
        });

        return redirect()
            ->route('librarian.books.index')
            ->with('success', 'Book returned successfully.');
    }

    /**
     * Display the Lost Books register.
     */
    public function lost(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        $query = BookIssue::where('school_id', $schoolId)
            ->where('status', 'lost')
            ->with([
                'book.author',
                'student',
                'teacher.user',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%")
                        ->orWhereHas('author', function ($authorQuery) use ($search) {
                            $authorQuery->where('name', 'like', "%{$search}%");
                        });
                })
                ->orWhereHas('student', function ($studentQuery) use ($search) {
                    $studentQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('admission_number', 'like', "%{$search}%")
                        ->orWhere('guardian_phone', 'like', "%{$search}%");
                })
                ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                    $teacherQuery->where('employee_number', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            });
        }

        $lostCount = BookIssue::where('school_id', $schoolId)
            ->where('status', 'lost')
            ->count();

        $lostCopiesCount = $lostCount;

        $lostBooks = $query
            ->latest('lost_at')
            ->paginate(15)
            ->withQueryString();

        return view('librarian.books.lost', compact(
            'lostBooks',
            'lostCount',
            'lostCopiesCount'
        ));
    }

    /**
     * Display returned books.
     */
    public function returned(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        $query = BookIssue::where('school_id', $schoolId)
            ->where('status', 'returned')
            ->with([
                'book.author',
                'student',
                'teacher.user',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%")
                        ->orWhereHas('author', function ($authorQuery) use ($search) {
                            $authorQuery->where('name', 'like', "%{$search}%");
                        });
                })
                ->orWhereHas('student', function ($studentQuery) use ($search) {
                    $studentQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('admission_number', 'like', "%{$search}%");
                })
                ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                    $teacherQuery->where('employee_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            });
        }

        $returnedCount = BookIssue::where('school_id', $schoolId)
            ->where('status', 'returned')
            ->count();

        $returnedBooks = $query
            ->latest('returned_at')
            ->paginate(15)
            ->withQueryString();

        return view('librarian.books.returned', compact(
            'returnedBooks',
            'returnedCount'
        ));
    }

    /**
     * Display the Issue Book form.
     */
    public function create()
    {
        $schoolId = auth()->user()->school_id;

        $books = Book::where('school_id', $schoolId)
            ->where('is_active', true)
            ->where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        $teachers = Teacher::where('school_id', $schoolId)
            ->where('employment_status', 'active')
            ->whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId)
                    ->where('is_active', true);
            })
            ->with('user')
            ->orderBy('employee_number')
            ->get();

        return view('librarian.books.create', compact(
            'books',
            'students',
            'teachers'
        ));
    }

    /**
     * Save a new book issue.
     */
    public function store(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        $validated = $this->validateIssue($request);

        $studentId = $validated['borrower_type'] === 'student'
            ? $validated['student_id']
            : null;

        $teacherId = $validated['borrower_type'] === 'teacher'
            ? $validated['teacher_id']
            : null;

        DB::transaction(function () use (
            $validated,
            $schoolId,
            $studentId,
            $teacherId
        ) {
            $book = Book::where('school_id', $schoolId)
                ->where('is_active', true)
                ->whereKey($validated['book_id'])
                ->lockForUpdate()
                ->first();

            if (!$book || $book->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'The selected book is not available.',
                ]);
            }

            $this->verifyBorrower($schoolId, $studentId, $teacherId);

            $book->decrement('available_copies');

            BookIssue::create([
                'school_id' => $schoolId,
                'book_id' => $book->id,
                'student_id' => $studentId,
                'teacher_id' => $teacherId,
                'issued_by' => auth()->id(),
                'issued_at' => $validated['issued_at'],
                'due_date' => $validated['due_date'],
                'status' => 'issued',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('librarian.books.index')
            ->with('success', 'Book issued successfully.');
    }

    /**
     * Display an individual issue record.
     */
    public function show(BookIssue $bookIssue)
    {
        $issue = $this->schoolIssue($bookIssue);

        $issue->load([
            'book.author',
            'book.category',
            'student',
            'teacher.user',
            'issuedBy',
        ]);

        return view('librarian.books.show', compact('issue'));
    }

    /**
     * Display the Edit Issue form.
     */
    public function edit(BookIssue $bookIssue)
    {
        $schoolId = auth()->user()->school_id;

        $issue = $this->schoolIssue($bookIssue);

        if ($issue->status !== 'issued') {
            return redirect()
                ->route('librarian.books.index')
                ->with('error', 'Returned book issues cannot be edited.');
        }

        $books = Book::where('school_id', $schoolId)
            ->where(function ($query) use ($issue) {
                $query->where(function ($subQuery) {
                    $subQuery->where('is_active', true)
                        ->where('available_copies', '>', 0);
                })->orWhere('id', $issue->book_id);
            })
            ->orderBy('title')
            ->get();

        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get();

        $teachers = Teacher::where('school_id', $schoolId)
            ->where('employment_status', 'active')
            ->whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId)
                    ->where('is_active', true);
            })
            ->with('user')
            ->orderBy('employee_number')
            ->get();

        return view('librarian.books.edit', compact(
            'issue',
            'books',
            'students',
            'teachers'
        ));
    }

    /**
     * Update an existing book issue.
     */
    public function update(Request $request, BookIssue $bookIssue)
    {
        $schoolId = auth()->user()->school_id;

        $validated = $this->validateIssue($request);

        $studentId = $validated['borrower_type'] === 'student'
            ? $validated['student_id']
            : null;

        $teacherId = $validated['borrower_type'] === 'teacher'
            ? $validated['teacher_id']
            : null;

        DB::transaction(function () use (
            $bookIssue,
            $validated,
            $schoolId,
            $studentId,
            $teacherId
        ) {
            $issue = BookIssue::where('school_id', $schoolId)
                ->whereKey($bookIssue->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($issue->status !== 'issued') {
                throw ValidationException::withMessages([
                    'book_id' => 'Returned book issues cannot be edited.',
                ]);
            }

            $this->verifyBorrower($schoolId, $studentId, $teacherId);

            $oldBookId = $issue->book_id;
            $newBookId = (int) $validated['book_id'];

            $bookIds = array_unique([$oldBookId, $newBookId]);
            sort($bookIds);

            $lockedBooks = Book::where('school_id', $schoolId)
                ->whereIn('id', $bookIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldBook = $lockedBooks->get($oldBookId);
            $newBook = $lockedBooks->get($newBookId);

            if (!$oldBook || !$newBook) {
                throw ValidationException::withMessages([
                    'book_id' => 'The selected book could not be found in this school.',
                ]);
            }

            if ($oldBookId !== $newBookId) {
                if (!$newBook->is_active || $newBook->available_copies < 1) {
                    throw ValidationException::withMessages([
                        'book_id' => 'The selected book has no available copies.',
                    ]);
                }

                $oldBook->increment('available_copies');
                $newBook->decrement('available_copies');
            }

            $issue->update([
                'book_id' => $newBookId,
                'student_id' => $studentId,
                'teacher_id' => $teacherId,
                'issued_at' => $validated['issued_at'],
                'due_date' => $validated['due_date'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('librarian.books.index')
            ->with('success', 'Book issue updated successfully.');
    }

    /**
     * Delete an active issue and restore the book copy.
     */
    public function destroy(BookIssue $bookIssue)
    {
        $schoolId = auth()->user()->school_id;

        DB::transaction(function () use ($bookIssue, $schoolId) {

            $issue = BookIssue::where('school_id', $schoolId)
                ->whereKey($bookIssue->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($issue->status !== 'issued') {
                throw ValidationException::withMessages([
                    'issue' => 'Returned book issues cannot be deleted.',
                ]);
            }

            $book = Book::where('school_id', $schoolId)
                ->whereKey($issue->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->available_copies < $book->total_copies) {
                $book->increment('available_copies');
            }

            $issue->delete();
        });

        return redirect()
            ->route('librarian.books.index')
            ->with('success', 'Book issue deleted and the available copy restored.');
    }

    /**
     * Validate issue form data.
     */
    private function validateIssue(Request $request): array
    {
        return $request->validate([
            'book_id' => [
                'required',
                'integer',
                'exists:books,id',
            ],

            'borrower_type' => [
                'required',
                'in:student,teacher',
            ],

            'student_id' => [
                'nullable',
                'required_if:borrower_type,student',
                'integer',
                'exists:students,id',
            ],

            'teacher_id' => [
                'nullable',
                'required_if:borrower_type,teacher',
                'integer',
                'exists:teachers,id',
            ],

            'issued_at' => [
                'required',
                'date',
            ],

            'due_date' => [
                'required',
                'date',
                'after_or_equal:issued_at',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);
    }

    /**
     * Verify that the selected borrower belongs to this school.
     */
    private function verifyBorrower(
        int $schoolId,
        ?int $studentId,
        ?int $teacherId
    ): void {
        if ($studentId && $teacherId) {
            throw ValidationException::withMessages([
                'borrower_type' => 'Select either a student or a teacher, not both.',
            ]);
        }

        if (!$studentId && !$teacherId) {
            throw ValidationException::withMessages([
                'borrower_type' => 'Please select a borrower.',
            ]);
        }

        if ($studentId) {
            $validStudent = Student::where('school_id', $schoolId)
                ->where('is_active', true)
                ->whereKey($studentId)
                ->exists();

            if (!$validStudent) {
                throw ValidationException::withMessages([
                    'student_id' => 'The selected student is not active or does not belong to this school.',
                ]);
            }
        }

        if ($teacherId) {
            $validTeacher = Teacher::where('school_id', $schoolId)
                ->where('employment_status', 'active')
                ->whereKey($teacherId)
                ->whereHas('user', function ($query) use ($schoolId) {
                    $query->where('school_id', $schoolId)
                        ->where('is_active', true);
                })
                ->exists();

            if (!$validTeacher) {
                throw ValidationException::withMessages([
                    'teacher_id' => 'The selected teacher is not active or does not belong to this school.',
                ]);
            }
        }
    }

    /**
     * Retrieve an issue belonging to the authenticated school.
     */
    private function schoolIssue(BookIssue $bookIssue): BookIssue
    {
        return BookIssue::where('school_id', auth()->user()->school_id)
            ->whereKey($bookIssue->id)
            ->firstOrFail();
    }
}
