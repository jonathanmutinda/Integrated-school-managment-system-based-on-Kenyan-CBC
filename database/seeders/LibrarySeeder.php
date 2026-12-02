<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\BookCategory;
use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Use the existing school.
            $school = School::where('code', 'NSS001')->first()
                ?? School::query()->firstOrFail();

            $schoolId = $school->id;

            // Find existing borrowers.
            $students = Student::where('school_id', $schoolId)
                ->orderBy('id')
                ->take(6)
                ->get();

            $teachers = Teacher::where('school_id', $schoolId)
                ->orderBy('id')
                ->take(3)
                ->get();

            // Find a staff account to process book issues.
            $issuedBy = User::where('school_id', $schoolId)
                ->whereIn('role', ['librarian', 'admin', 'super_admin'])
                ->value('id');

            /*
            |--------------------------------------------------------------------------
            | 1. BOOK CATEGORIES
            |--------------------------------------------------------------------------
            */

            $categoryData = [
                ['name' => 'Mathematics', 'description' => 'Mathematics textbooks and reference materials.'],
                ['name' => 'Sciences', 'description' => 'Biology, Chemistry and Physics books.'],
                ['name' => 'Languages', 'description' => 'English, Kiswahili and other language books.'],
                ['name' => 'Literature', 'description' => 'Novels, poetry and literary works.'],
                ['name' => 'Reference', 'description' => 'Dictionaries, encyclopedias and reference books.'],
                ['name' => 'History and Geography', 'description' => 'History, geography and social studies books.'],
            ];

            $categories = [];

            foreach ($categoryData as $data) {
                $categories[$data['name']] = BookCategory::firstOrCreate(
                    [
                        'school_id' => $schoolId,
                        'name' => $data['name'],
                    ],
                    [
                        'description' => $data['description'],
                        'is_active' => true,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. AUTHORS
            |--------------------------------------------------------------------------
            */

            $authorData = [
                ['name' => 'Ngugi wa Thiong’o', 'biography' => 'Kenyan author and literary scholar.'],
                ['name' => 'Chinua Achebe', 'biography' => 'Nigerian novelist and writer.'],
                ['name' => 'William Shakespeare', 'biography' => 'English playwright and poet.'],
                ['name' => 'George Orwell', 'biography' => 'English novelist and essayist.'],
                ['name' => 'Jomo Kenyatta', 'biography' => 'Kenyan author and historical figure.'],
            ];

            $authors = [];

            foreach ($authorData as $data) {
                $authors[$data['name']] = Author::firstOrCreate(
                    [
                        'school_id' => $schoolId,
                        'name' => $data['name'],
                    ],
                    [
                        'biography' => $data['biography'],
                        'is_active' => true,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. PUBLISHERS
            |--------------------------------------------------------------------------
            */

            $publisherData = [
                ['name' => 'East African Educational Publishers', 'publication_date' => '2020-01-15'],
                ['name' => 'Oxford University Press', 'publication_date' => '2021-06-10'],
                ['name' => 'Longhorn Publishers', 'publication_date' => '2022-03-20'],
            ];

            $publishers = [];

            foreach ($publisherData as $data) {
                $publishers[$data['name']] = Publisher::firstOrCreate(
                    [
                        'school_id' => $schoolId,
                        'name' => $data['name'],
                    ],
                    [
                        'publication_date' => $data['publication_date'],
                        'is_active' => true,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. BOOK INVENTORY
            |--------------------------------------------------------------------------
            */

            $bookData = [
                [
                    'title' => 'Mathematics Secondary Course',
                    'isbn' => 'LIB-978000001',
                    'category' => 'Mathematics',
                    'author' => 'Jomo Kenyatta',
                    'publisher' => 'Longhorn Publishers',
                    'year' => 2022,
                    'copies' => 10,
                    'shelf' => 'A-01',
                ],
                [
                    'title' => 'Introduction to Biology',
                    'isbn' => 'LIB-978000002',
                    'category' => 'Sciences',
                    'author' => 'George Orwell',
                    'publisher' => 'Oxford University Press',
                    'year' => 2021,
                    'copies' => 8,
                    'shelf' => 'B-01',
                ],
                [
                    'title' => 'Chemistry for Secondary Schools',
                    'isbn' => 'LIB-978000003',
                    'category' => 'Sciences',
                    'author' => 'Chinua Achebe',
                    'publisher' => 'Longhorn Publishers',
                    'year' => 2023,
                    'copies' => 12,
                    'shelf' => 'B-02',
                ],
                [
                    'title' => 'The River Between',
                    'isbn' => 'LIB-978000004',
                    'category' => 'Literature',
                    'author' => 'Ngugi wa Thiong’o',
                    'publisher' => 'East African Educational Publishers',
                    'year' => 2020,
                    'copies' => 10,
                    'shelf' => 'C-01',
                ],
                [
                    'title' => 'Things Fall Apart',
                    'isbn' => 'LIB-978000005',
                    'category' => 'Literature',
                    'author' => 'Chinua Achebe',
                    'publisher' => 'East African Educational Publishers',
                    'year' => 2019,
                    'copies' => 9,
                    'shelf' => 'C-02',
                ],
                [
                    'title' => 'English Grammar and Composition',
                    'isbn' => 'LIB-978000006',
                    'category' => 'Languages',
                    'author' => 'William Shakespeare',
                    'publisher' => 'Oxford University Press',
                    'year' => 2022,
                    'copies' => 10,
                    'shelf' => 'D-01',
                ],
                [
                    'title' => 'World History',
                    'isbn' => 'LIB-978000007',
                    'category' => 'History and Geography',
                    'author' => 'Jomo Kenyatta',
                    'publisher' => 'Longhorn Publishers',
                    'year' => 2021,
                    'copies' => 7,
                    'shelf' => 'E-01',
                ],
                [
                    'title' => 'Oxford School Dictionary',
                    'isbn' => 'LIB-978000008',
                    'category' => 'Reference',
                    'author' => 'William Shakespeare',
                    'publisher' => 'Oxford University Press',
                    'year' => 2023,
                    'copies' => 6,
                    'shelf' => 'F-01',
                ],
            ];

            $books = [];

            foreach ($bookData as $data) {
                $books[$data['isbn']] = Book::firstOrCreate(
                    [
                        'school_id' => $schoolId,
                        'isbn' => $data['isbn'],
                    ],
                    [
                        'category_id' => $categories[$data['category']]->id,
                        'author_id' => $authors[$data['author']]->id,
                        'publisher_id' => $publishers[$data['publisher']]->id,
                        'title' => $data['title'],
                        'language' => 'English',
                        'publication_year' => $data['year'],
                        'total_copies' => $data['copies'],
                        'available_copies' => $data['copies'],
                        'shelf_location' => $data['shelf'],
                        'description' => 'Sample library book for school learning and reference.',
                        'is_active' => true,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5. BORROWING TRANSACTIONS
            |--------------------------------------------------------------------------
            */

            $borrowers = [];

            foreach ($students as $student) {
                $borrowers[] = [
                    'student_id' => $student->id,
                    'teacher_id' => null,
                ];
            }

            foreach ($teachers as $teacher) {
                $borrowers[] = [
                    'student_id' => null,
                    'teacher_id' => $teacher->id,
                ];
            }

            // Do not create borrowing records without existing borrowers.
            if (count($borrowers) === 0) {
                return;
            }

            $today = today();

            $transactions = [
                [
                    'isbn' => 'LIB-978000001',
                    'status' => 'issued',
                    'issued_days_ago' => 5,
                    'due_days' => 9,
                    'returned_days' => null,
                    'lost_days' => null,
                    'note' => 'Current mathematics textbook borrowing.',
                ],
                [
                    'isbn' => 'LIB-978000002',
                    'status' => 'issued',
                    'issued_days_ago' => 20,
                    'due_days' => -6,
                    'returned_days' => null,
                    'lost_days' => null,
                    'note' => 'Overdue biology textbook borrowing.',
                ],
                [
                    'isbn' => 'LIB-978000003',
                    'status' => 'issued',
                    'issued_days_ago' => 3,
                    'due_days' => 11,
                    'returned_days' => null,
                    'lost_days' => null,
                    'note' => 'Current chemistry textbook borrowing.',
                ],
                [
                    'isbn' => 'LIB-978000004',
                    'status' => 'returned',
                    'issued_days_ago' => 30,
                    'due_days' => -16,
                    'returned_days' => 18,
                    'lost_days' => null,
                    'note' => 'Returned literature book.',
                ],
                [
                    'isbn' => 'LIB-978000005',
                    'status' => 'returned',
                    'issued_days_ago' => 25,
                    'due_days' => -11,
                    'returned_days' => 14,
                    'lost_days' => null,
                    'note' => 'Completed literature borrowing.',
                ],
                [
                    'isbn' => 'LIB-978000006',
                    'status' => 'lost',
                    'issued_days_ago' => 40,
                    'due_days' => -26,
                    'returned_days' => null,
                    'lost_days' => 20,
                    'note' => 'Lost English grammar textbook.',
                ],
                [
                    'isbn' => 'LIB-978000007',
                    'status' => 'issued',
                    'issued_days_ago' => 2,
                    'due_days' => 12,
                    'returned_days' => null,
                    'lost_days' => null,
                    'note' => 'Current history book borrowing.',
                ],
                [
                    'isbn' => 'LIB-978000008',
                    'status' => 'returned',
                    'issued_days_ago' => 15,
                    'due_days' => -1,
                    'returned_days' => 2,
                    'lost_days' => null,
                    'note' => 'Returned reference dictionary.',
                ],
            ];

            foreach ($transactions as $index => $data) {
                $borrower = $borrowers[$index % count($borrowers)];

                $note = 'LIBRARY_SAMPLE: ' . $data['note'];

                BookIssue::updateOrCreate(
                    [
                        'school_id' => $schoolId,
                        'notes' => $note,
                    ],
                    [
                        'book_id' => $books[$data['isbn']]->id,
                        'student_id' => $borrower['student_id'],
                        'teacher_id' => $borrower['teacher_id'],
                        'issued_by' => $issuedBy,
                        'issued_at' => $today->copy()
                            ->subDays($data['issued_days_ago'])
                            ->toDateString(),
                        'due_date' => $today->copy()
                            ->addDays($data['due_days'])
                            ->toDateString(),
                        'returned_at' => $data['returned_days'] !== null
                            ? $today->copy()->subDays($data['returned_days'])->toDateString()
                            : null,
                        'lost_at' => $data['lost_days'] !== null
                            ? $today->copy()->subDays($data['lost_days'])->toDateString()
                            : null,
                        'status' => $data['status'],
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 6. UPDATE AVAILABLE COPIES
            |--------------------------------------------------------------------------
            |
            | Issued and lost books are not available for borrowing.
            | Returned books are available again.
            */

            foreach ($books as $book) {
                $unavailable = BookIssue::where('school_id', $schoolId)
                    ->where('book_id', $book->id)
                    ->whereIn('status', ['issued', 'lost'])
                    ->count();

                $book->update([
                    'available_copies' => max(
                        0,
                        $book->total_copies - $unavailable
                    ),
                ]);
            }
        });

        $this->command->info('Library sample data seeded successfully.');
    }
}
