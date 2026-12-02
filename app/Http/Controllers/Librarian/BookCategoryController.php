<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookCategoryController extends Controller
{
    /**
     * Get the authenticated librarian's school ID.
     */
    private function schoolId(): int
    {
        return (int) auth()->user()->school_id;
    }

    /**
     * Display all categories belonging to the current school.
     */
    public function index(Request $request)
    {
        $schoolId = $this->schoolId();

        $query = BookCategory::where('school_id', $schoolId);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalCategories = BookCategory::where('school_id', $schoolId)
            ->count();

        $activeCategories = BookCategory::where('school_id', $schoolId)
            ->where('is_active', true)
            ->count();

        $inactiveCategories = BookCategory::where('school_id', $schoolId)
            ->where('is_active', false)
            ->count();

        return view('librarian.categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories'
        ));
    }

    /**
     * Show the create category form.
     */
    public function create()
    {
        return view('librarian.categories.create');
    }

    /**
     * Store a new category.
     */
    public function store(Request $request)
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('book_categories', 'name')
                    ->where('school_id', $schoolId),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        BookCategory::create([
            'school_id' => $schoolId,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('librarian.categories.index')
            ->with('success', 'Book category created successfully.');
    }

    /**
     * Show the edit category form.
     */
    public function edit(BookCategory $category)
    {
        $category = $this->schoolCategory($category);

        return view('librarian.categories.edit', compact('category'));
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, BookCategory $category)
    {
        $category = $this->schoolCategory($category);

        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('book_categories', 'name')
                    ->where('school_id', $schoolId)
                    ->ignore($category->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $category->update($validated);

        return redirect()
            ->route('librarian.categories.index')
            ->with('success', 'Book category updated successfully.');
    }

    /**
     * Delete a category if no books are assigned to it.
     */
    public function destroy(BookCategory $category)
    {
        $category = $this->schoolCategory($category);

        if ($category->books()->exists()) {
            return redirect()
                ->route('librarian.categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because books are assigned to it. You can edit it or mark it inactive instead.'
                );
        }

        $category->delete();

        return redirect()
            ->route('librarian.categories.index')
            ->with('success', 'Book category deleted successfully.');
    }

    /**
     * Ensure a category belongs to the authenticated librarian's school.
     */
    private function schoolCategory(BookCategory $category): BookCategory
    {
        abort_unless(
            $category->school_id === $this->schoolId(),
            404
        );

        return $category;
    }
}
