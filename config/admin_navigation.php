<?php

/*
|--------------------------------------------------------------------------
| Admin sidebar navigation
|--------------------------------------------------------------------------
| One place to extend the menu. Nothing else has to be duplicated.
|
| - 'route'  : a named route. If the route is not registered yet, the entry is
|              shown greyed-out ("coming soon") instead of producing an error.
| - 'active' : route-name pattern that marks the group as current.
| - 'icon'   : a name from resources/views/components/icon.blade.php
|
| IMPORTANT: hiding a menu entry is NOT authorisation. Every route must still be
| protected by the `role:` middleware and school-scoped queries.
*/

return [
    'groups' => [

        ['label' => 'Dashboard', 'icon' => 'grid', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],

        [
            'label' => 'Students',
            'icon' => 'students',
            'active' => 'admin.students.*',
            'default_open' => true,
            'items' => [
                ['label' => 'All Students', 'route' => 'admin.students.index'],
                ['label' => 'Register Student', 'route' => 'admin.students.create'],
                ['label' => 'Import Students', 'route' => 'admin.students.import'],
                ['label' => 'Admissions', 'route' => 'admin.admissions.index'],
                ['label' => 'Transfers', 'route' => 'admin.transfers.index'],
                ['label' => 'Student Groups', 'route' => 'admin.student-groups.index'],
            ],
        ],

        [
            'label' => 'Teachers',
            'icon' => 'teachers',
            'active' => 'admin.teachers.*',
            'items' => [
                ['label' => 'All Teachers', 'route' => 'admin.teachers.index'],
                ['label' => 'Add Teacher', 'route' => 'admin.teachers.create'],
                ['label' => 'Teacher Assignments', 'route' => 'admin.teacher-assignments.index'],
                ['label' => 'Teacher Activity', 'route' => 'admin.teacher-activity.index'],
            ],
        ],

        [
            'label' => 'Academic',
            'icon' => 'academic',
            'active' => 'admin.academic.*',
            'items' => [
                ['label' => 'Classes', 'route' => 'admin.classes.index'],
                ['label' => 'Subjects', 'route' => 'admin.subjects.index'],
                ['label' => 'Teacher-Subject Allocation', 'route' => 'admin.subject-allocations.index'],
                ['label' => 'Academic Years', 'route' => 'admin.academic-years.index'],
                ['label' => 'Terms', 'route' => 'admin.terms.index'],
                ['label' => 'Timetable', 'route' => 'admin.timetable.index'],
            ],
        ],

        [
            'label' => 'CBC',
            'icon' => 'cbc',
            'active' => 'admin.cbc.*',
            'items' => [
                ['label' => 'Competencies', 'route' => 'admin.cbc.competencies'],
                ['label' => 'Assessments', 'route' => 'admin.cbc.assessments'],
                ['label' => 'Student Progress', 'route' => 'admin.cbc.progress'],
                ['label' => 'Performance Reports', 'route' => 'admin.cbc.reports'],
            ],
        ],

        [
            'label' => 'Attendance',
            'icon' => 'attendance',
            'active' => 'admin.attendance.*',
            'items' => [
                ['label' => 'Student Attendance', 'route' => 'admin.attendance.students'],
                ['label' => 'Teacher Attendance', 'route' => 'admin.attendance.teachers'],
                ['label' => 'Attendance Reports', 'route' => 'admin.attendance.reports'],
            ],
        ],

        // FEES
// FEES
[
    'label' => 'Fees',
    'icon' => 'fees',
    'active' => ['admin.fee-payments.*', 'admin.fees.*', 'admin.reports.daily-payments'],
    'items' => [
        ['label' => 'Record Fee Payment', 'route' => 'admin.fee-payments.create'],
        ['label' => 'Payment History', 'route' => 'admin.fee-payments.history'],
        ['label' => 'Daily Payment Report', 'route' => 'admin.reports.daily-payments'],
        ['label' => 'Fee Statements', 'route' => 'admin.fees.statements'],
        ['label' => 'Outstanding Fees', 'route' => 'admin.fees.outstanding'],
        ['label' => 'Fee Balances', 'route' => 'admin.fees.balances'],
    ],
],
        [
            'label' => 'Library',
            'icon' => 'library',
            'active' => ['admin.library.*', 'admin.reports.*'],
            'items' => [
                ['label' => 'Book Inventory Report', 'route' => 'admin.reports.inventory'],
                ['label' => 'Issued Books Report', 'route' => 'admin.reports.issued'],
                ['label' => 'Returned Books Report', 'route' => 'admin.reports.returned'],
                ['label' => 'Overdue Books Report', 'route' => 'admin.reports.overdue'],
                ['label' => 'Lost Books Report', 'route' => 'admin.reports.lost'],
                ['label' => 'Borrowing History', 'route' => 'admin.reports.borrowing-history'],
            ],
        ],

       [
    'label' => 'Reports',
    'icon' => 'reports',
    'active' => 'admin.reports.*',
    'items' => [
        ['label' => 'Admission Report', 'route' => 'admin.reports.admissions'],
        ['label' => 'Academic Reports', 'route' => 'admin.reports.academic'],
        ['label' => 'Attendance Reports', 'route' => 'admin.reports.attendance'],
        ['label' => 'Financial Reports', 'route' => 'admin.reports.financial'],
    ],
],

        [
            'label' => 'Users',
            'icon' => 'users',
            'active' => 'admin.users.*',
            'items' => [
                ['label' => 'School Users', 'route' => 'admin.users.index'],
                ['label' => 'Roles & Permissions', 'route' => 'admin.users.roles'],
            ],
        ],

        [
            'label' => 'Settings',
            'icon' => 'settings',
            'active' => 'admin.settings.*',
            'items' => [
                ['label' => 'School Profile', 'route' => 'admin.settings.school'],
                ['label' => 'System Settings', 'route' => 'admin.settings.system'],
            ],
        ],

    ],
];
