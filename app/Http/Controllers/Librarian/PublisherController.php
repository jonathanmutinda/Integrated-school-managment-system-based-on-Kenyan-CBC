<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    private function schoolId(): int
    {
        return (int) auth()->user()->school_id;
    }

    public function index(Request $request)
    {
        $schoolId = $this->schoolId();

        $query = Publisher::where('school_id', $schoolId)
            ->withCount('books');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $publishers = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalPublishers = Publisher::where('school_id', $schoolId)->count();

        $totalBooks = Publisher::where('school_id', $schoolId)
            ->withCount('books')
            ->get()
            ->sum('books_count');

        $publishersWithBooks = Publisher::where('school_id', $schoolId)
            ->has('books')
            ->count();

        return view('librarian.publishers.index', compact(
            'publishers',
            'totalPublishers',
            'totalBooks',
            'publishersWithBooks'
        ));
    }

    public function create()
    {
        return view('librarian.publishers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('publishers', 'name')
                    ->where('school_id', $this->schoolId()),
            ],
            'publication_date' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
        ]);

        Publisher::create([
            ...$validated,
            'school_id' => $this->schoolId(),
        ]);

        return redirect()
            ->route('librarian.publishers.index')
            ->with('success', 'Publisher added successfully.');
    }

    public function show(Publisher $publisher)
    {
        $publisher = $this->findSchoolPublisher($publisher);
        $publisher->load('books');

        return view('librarian.publishers.show', compact('publisher'));
    }

    public function edit(Publisher $publisher)
    {
        $publisher = $this->findSchoolPublisher($publisher);

        return view('librarian.publishers.edit', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $publisher = $this->findSchoolPublisher($publisher);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('publishers', 'name')
                    ->where('school_id', $this->schoolId())
                    ->ignore($publisher->id),
            ],
            'publication_date' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
        ]);

        $publisher->update($validated);

        return redirect()
            ->route('librarian.publishers.index')
            ->with('success', 'Publisher updated successfully.');
    }

    public function destroy(Publisher $publisher)
    {
        $publisher = $this->findSchoolPublisher($publisher);

        if ($publisher->books()->exists()) {
            return back()->with(
                'error',
                'This publisher cannot be deleted because books are linked to it.'
            );
        }

        $publisher->delete();

        return redirect()
            ->route('librarian.publishers.index')
            ->with('success', 'Publisher deleted successfully.');
    }

    private function findSchoolPublisher(Publisher $publisher): Publisher
    {
        return Publisher::where('school_id', $this->schoolId())
            ->findOrFail($publisher->id);
    }
}