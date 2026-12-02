<?php

return [

    'groups' => [

        // Dashboard
        [
            'label' => 'Dashboard',
            'icon' => 'grid',
            'route' => 'librarian.dashboard',
        ],

        // Books
        [
            'label' => 'Books',
            'icon' => 'library',
            'active' => 'librarian.books.*',
            'default_open' => true,
            'items' => [
                [
                    'label' => 'All Books',
                    'icon' => 'book',
                    'route' => 'librarian.inventory.index',
                ],
                [
                    'label' => 'Issue a Book',
                    'icon' => 'arrow',
                    'route' => 'librarian.books.index',
                ],
                [
                    'label' => 'Book Categories',
                    'icon' => 'grid',
                    'route' => 'librarian.categories.index',
                ],
                [
                    'label' => 'Lost Books',
                    'icon' => 'alert',
                    'route' => 'librarian.books.lost',
                ],
                [
                    'label' => 'Returned Books',
                    'icon' => 'check',
                    'route' => 'librarian.books.returned',
                ],
            ],
        ],

        // Authors
        [
            'label' => 'Authors',
            'icon' => 'users',
            'route' => 'librarian.authors.index',
        ],

        // Publishers
        [
            'label' => 'Publishers',
            'icon' => 'school',
            'route' => 'librarian.publishers.index',
        ],

        // Library Members
        [
            'label' => 'Library Members',
            'icon' => 'students',
            'active' => 'librarian.members.*',
            'items' => [
                [
                    'label' => 'Students',
                    'icon' => 'students',
                    'route' => 'librarian.members.students.index',
                ],
                [
                    'label' => 'Teachers',
                    'icon' => 'teachers',
                    'route' => 'librarian.members.teachers.index',
                ],
            ],
        ],

        // Library Reports
        [
            'label' => 'Library Reports',
            'icon' => 'reports',
            'active' => 'librarian.reports.*',
            'items' => [
                [
                    'label' => 'Book Inventory Report',
                    'icon' => 'book',
                    'route' => 'librarian.reports.inventory',
                ],
                [
                    'label' => 'Issued Books Report',
                    'icon' => 'arrow',
                    'route' => 'librarian.reports.issued',
                ],
                [
                    'label' => 'Returned Books Report',
                    'icon' => 'check',
                    'route' => 'librarian.reports.returned',
                ],
                [
                    'label' => 'Overdue Books Report',
                    'icon' => 'clock',
                    'route' => 'librarian.reports.overdue',
                ],
                [
                    'label' => 'Lost Books Report',
                    'icon' => 'alert',
                    'route' => 'librarian.reports.lost',
                ],
                [
                    'label' => 'Borrowing History Report',
                    'icon' => 'calendar',
                    'route' => 'librarian.reports.borrowing-history',
                ],
            ],
        ],

    ],

];
