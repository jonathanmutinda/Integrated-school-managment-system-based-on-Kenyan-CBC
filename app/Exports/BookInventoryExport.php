<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BookInventoryExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $schoolId;
    protected $search;
    protected $categoryId;
    protected $status;

    public function __construct($schoolId, $search = null, $categoryId = null, $status = null)
    {
        $this->schoolId = $schoolId;
        $this->search = $search;
        $this->categoryId = $categoryId;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Book::with(['category', 'author', 'publisher'])
            ->where('school_id', $this->schoolId);

        if ($this->search) {
            $search = trim($this->search);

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

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->status === 'available') {
            $query->where('available_copies', '>', 0)
                ->where('is_active', true);
        } elseif ($this->status === 'out_of_stock') {
            $query->where('available_copies', '<=', 0)
                ->where('is_active', true);
        } elseif ($this->status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->orderBy('title')->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'ISBN',
            'Book Title',
            'Category',
            'Author',
            'Publisher',
            'Total Copies',
            'Available Copies',
            'Issued Copies',
            'Status',
        ];
    }

    public function map($book): array
    {
        $issuedCopies = max(
            0,
            (int) $book->total_copies - (int) $book->available_copies
        );

        $status = !$book->is_active
            ? 'Inactive'
            : ($book->available_copies > 0 ? 'Available' : 'Out of Stock');

        static $rowNumber = 0;
        $rowNumber++;

        return [
            $rowNumber,
            $book->isbn,
            $book->title,
            $book->category?->name ?? '—',
            $book->author?->name ?? '—',
            $book->publisher?->name ?? '—',
            $book->total_copies,
            $book->available_copies,
            $issuedCopies,
            $status,
        ];
    }
}
