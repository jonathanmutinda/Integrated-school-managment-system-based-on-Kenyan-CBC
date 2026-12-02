<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    /**
     * Get the logged-in librarian's school ID.
     */
    private function schoolId(): int
    {
        return (int) auth()->user()->school_id;
    }

    /**
     * Display all authors.
     */
    public function index(Request $request)
    {
        $schoolId = $this->schoolId();

        $query = Author::where('school_id', $schoolId)
            ->withCount('books');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $authors = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalAuthors = Author::where('school_id', $schoolId)->count();

        $authorsWithBooks = Author::where('school_id', $schoolId)
            ->has('books')
            ->count();

        $totalBooks = Author::where('school_id', $schoolId)
            ->withCount('books')
            ->get()
            ->sum('books_count');

        return view('librarian.authors.index', compact(
            'authors',
            'totalAuthors',
            'authorsWithBooks',
            'totalBooks'
        ));
    }

    /**
     * Show the create author form.
     */
    public function create()
    {
        return view('librarian.authors.create');
    }

    /**
     * Save a new author.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('authors', 'name')
                    ->where('school_id', $this->schoolId()),
            ],
            'biography' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        Author::create([
            ...$validated,
            'school_id' => $this->schoolId(),
        ]);

        return redirect()
            ->route('librarian.authors.index')
            ->with('success', 'Author added successfully.');
    }

    /**
     * Display author details and associated books.
     */
    public function show(Author $author)
    {
        $author = $this->findSchoolAuthor($author);

        $author->load('books.category');

        return view('librarian.authors.show', compact('author'));
    }

    /**
     * Show the edit author form.
     */
    public function edit(Author $author)
    {
        $author = $this->findSchoolAuthor($author);

        return view('librarian.authors.edit', compact('author'));
    }

    /**
     * Update an author.
     */
    public function update(Request $request, Author $author)
    {
        $author = $this->findSchoolAuthor($author);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('authors', 'name')
                    ->where('school_id', $this->schoolId())
                    ->ignore($author->id),
            ],
            'biography' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $author->update($validated);

        return redirect()
            ->route('librarian.authors.index')
            ->with('success', 'Author updated successfully.');
    }

    /**
     * Delete an author who has no associated books.
     */
    public function destroy(Author $author)
    {
        $author = $this->findSchoolAuthor($author);

        if ($author->books()->exists()) {
            return back()->with(
                'error',
                'This author cannot be deleted because books are linked to them.'
            );
        }

        $author->delete();

        return redirect()
            ->route('librarian.authors.index')
            ->with('success', 'Author deleted successfully.');
    }

    /**
     * Find an author belonging to the logged-in librarian's school.
     */
    private function findSchoolAuthor(Author $author): Author
    {
        return Author::where('school_id', $this->schoolId())
            ->findOrFail($author->id);
    }
}
