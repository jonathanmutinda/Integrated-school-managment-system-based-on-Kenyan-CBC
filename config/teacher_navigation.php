
<?php

return [
    'groups' => [

        [
            'label' => 'Dashboard',
            'icon' => 'grid',
            'route' => 'teacher.dashboard',
            'active' => 'teacher.dashboard',
        ],

        [
            'label' => 'My Classes',
            'icon' => 'students',
            'active' => 'teacher.classes.*',
            'items' => [
                [
                    'label' => 'All My Classes',
                    'route' => 'teacher.classes.index',
                ],
                [
                    'label' => 'My Students',
                    'route' => 'teacher.students.index',
                ],
            ],
        ],

        [
            'label' => 'Academics',
            'icon' => 'book',
            'active' => 'teacher.academic.*',
            'items' => [
                [
                    'label' => 'My Subjects',
                    'route' => 'teacher.subjects.index',
                ],
                [
                    'label' => 'Assessments',
                    'route' => 'teacher.assessments.index',
                ],
                [
                    'label' => 'CBC Performance',
                    'route' => 'teacher.performance.index',
                ],
            ],
        ],

        [
            'label' => 'Attendance',
            'icon' => 'calendar',
            'route' => 'teacher.attendance.index',
            'active' => 'teacher.attendance.*',
        ],

        [
            'label' => 'Timetable',
            'icon' => 'clock',
            'route' => 'teacher.timetable.index',
            'active' => 'teacher.timetable.*',
        ],

        [
            'label' => 'Reports',
            'icon' => 'chart',
            'route' => 'teacher.reports.index',
            'active' => 'teacher.reports.*',
        ],

    ],
];
