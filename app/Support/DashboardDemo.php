<?php

namespace App\Support;

/**
 * The placeholder numbers that were hard-coded in the Figma Make design.
 * Only used when config('admin_dashboard.demo') is true, and every section
 * returned from here carries 'sample' => true so the UI can label it.
 */
class DashboardDemo
{
    public static function stats(): array
    {
        $s = ['sample' => true];

        return [
            'students'   => $s + ['value' => '1,245',     'meta' => '+42 this term',         'trend' => 'On track',        'trendTone' => 'up'],
            'teachers'   => $s + ['value' => '68',        'meta' => '64 active today',       'trend' => 'On track',        'trendTone' => 'up'],
            'classes'    => $s + ['value' => '24',        'meta' => 'Forms 1–4',             'trend' => 'On track',        'trendTone' => 'up'],
            'subjects'   => $s + ['value' => '18',        'meta' => '3 CBC pathways',        'trend' => 'On track',        'trendTone' => 'up'],
            'attendance' => $s + ['value' => '94.6%',     'meta' => '+1.8% vs last week',    'trend' => 'On track',        'trendTone' => 'up'],
            'fees'       => $s + ['value' => 'KSh 920K',  'meta' => '148 student accounts',  'trend' => 'Needs attention', 'trendTone' => 'down'],
        ];
    }

    public static function students(): array
    {
        return [
            'sample'  => true,
            'metrics' => [
                ['label' => 'Total students',  'value' => '1,245', 'note' => '+3.5% this term',   'tone' => 'positive'],
                ['label' => 'Male students',   'value' => '632',   'note' => '50.8% of total',    'tone' => null],
                ['label' => 'Female students', 'value' => '613',   'note' => '49.2% of total',    'tone' => null],
                ['label' => 'New admissions',  'value' => '42',    'note' => '12 this month',     'tone' => 'positive'],
                ['label' => 'Transfers',       'value' => '11',    'note' => '7 in, 4 out',       'tone' => null],
                ['label' => 'Inactive',        'value' => '8',     'note' => 'Requires review',   'tone' => 'warning'],
            ],
            'byForm' => ['labels' => ['Form 1', 'Form 2', 'Form 3', 'Form 4'], 'values' => [78, 86, 74, 91]],
        ];
    }

    public static function attention(): array
    {
        return [
            'sample' => true,
            'total'  => 18,
            'items'  => [
                ['label' => 'Incomplete student records',   'count' => 5, 'action' => 'Review',    'route' => 'admin.students.index'],
                ['label' => 'Classes without class teachers', 'count' => 2, 'action' => 'Assign',  'route' => 'admin.classes.index'],
                ['label' => 'Subjects without teachers',    'count' => 3, 'action' => 'Assign',    'route' => 'admin.subject-allocations.index'],
                ['label' => 'Pending assessments',          'count' => 4, 'action' => 'Review',    'route' => 'admin.cbc.assessments'],
                ['label' => 'Incomplete teacher profiles',  'count' => 2, 'action' => 'Complete',  'route' => 'admin.teachers.index'],
                ['label' => 'Fee follow-ups overdue',       'count' => 2, 'action' => 'Follow up', 'route' => 'admin.fees.outstanding'],
            ],
        ];
    }

    public static function academic(): array
    {
        return [
            'sample'              => true,
            'percent'             => 76,
            'completed'           => 18,
            'pending'             => 6,
            'total'               => 24,
            'pending_assessments' => 12,
            'pending_marks'       => 7,
            'byForm'              => ['labels' => ['Form 1', 'Form 2', 'Form 3', 'Form 4'], 'values' => [92, 84, 71, 58]],
        ];
    }

    public static function attendance(): array
    {
        return [
            'sample'       => true,
            'percent'      => 95,
            'rate'         => '94.6%',
            'present'      => '1,177',
            'total'        => '1,245',
            'updated'      => '10:32 AM',
            'absent'       => 46,
            'late'         => 14,
            'not_recorded' => 8,
        ];
    }

    public static function teachers(): array
    {
        return [
            'sample' => true,
            'rows'   => [
                ['name' => 'Grace Wanjiku', 'department' => 'Sciences',  'subjects' => 'Mathematics, Physics', 'classes' => 'Form 3A, 4B', 'students' => '84', 'attendance' => '96%', 'status' => 'Active'],
                ['name' => 'Daniel Otieno', 'department' => 'Languages', 'subjects' => 'English, Literature',  'classes' => 'Form 1B, 2A', 'students' => '91', 'attendance' => '94%', 'status' => 'Active'],
                ['name' => 'Mary Njeri',    'department' => 'Sciences',  'subjects' => 'Biology, Agriculture', 'classes' => 'Form 2C, 3B', 'students' => '78', 'attendance' => '98%', 'status' => 'Active'],
                ['name' => 'Peter Mwangi',  'department' => 'Humanities', 'subjects' => 'History, CRE',        'classes' => 'Form 1A, 4A', 'students' => '86', 'attendance' => '89%', 'status' => 'On leave'],
            ],
        ];
    }

    public static function fees(): array
    {
        return [
            'sample'      => true,
            'collected'   => 'KSh 8.42M',
            'change'      => '+8.4%',
            'trend'       => ['labels' => ['May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'], 'values' => [45, 64, 52, 88, 72, 93]],
            'today'       => 'KSh 186K',
            'outstanding' => 'KSh 920K',
            'balances'    => '148',
            'rate'        => '90.2%',
        ];
    }

    public static function admissions(): array
    {
        return [
            'sample' => true,
            'rows'   => [
                ['number' => 'NSS/2026/1042', 'name' => 'Amara Achieng', 'class' => 'Form 1A', 'date' => '08 Oct 2026', 'guardian' => 'James Ochieng', 'status' => 'Admitted', 'tone' => 'green'],
                ['number' => 'NSS/2026/1041', 'name' => 'Ryan Kamau',    'class' => 'Form 2B', 'date' => '07 Oct 2026', 'guardian' => 'Esther Kamau',  'status' => 'Admitted', 'tone' => 'green'],
                ['number' => 'NSS/2026/1040', 'name' => 'Talia Wambui',  'class' => 'Form 1C', 'date' => '06 Oct 2026', 'guardian' => 'Samuel Maina',  'status' => 'Pending',  'tone' => 'orange'],
                ['number' => 'NSS/2026/1039', 'name' => 'Baraka Hassan', 'class' => 'Form 3A', 'date' => '04 Oct 2026', 'guardian' => 'Amina Hassan',  'status' => 'Admitted', 'tone' => 'green'],
            ],
        ];
    }

    public static function activity(): array
    {
        return [
            'sample' => true,
            'items'  => [
                ['icon' => 'teachers', 'title' => 'Teacher account created',     'detail' => 'Daniel Otieno by Joseph Mwangi',   'time' => '12 min ago', 'tone' => 'violet'],
                ['icon' => 'students', 'title' => 'New student registered',      'detail' => 'Amara Achieng by Lucy Njeri',      'time' => '38 min ago', 'tone' => 'blue'],
                ['icon' => 'book',     'title' => 'Subject created',             'detail' => 'Computer Science by Joseph Mwangi', 'time' => '1 hr ago',   'tone' => 'orange'],
                ['icon' => 'academic', 'title' => 'Teacher assigned to subject', 'detail' => 'Grace Wanjiku • Mathematics',      'time' => '2 hrs ago',  'tone' => 'cyan'],
                ['icon' => 'wallet',   'title' => 'Fee payment recorded',        'detail' => 'KSh 45,000 • NSS/2026/0964',       'time' => '3 hrs ago',  'tone' => 'green'],
                ['icon' => 'check',    'title' => 'Assessment completed',        'detail' => 'Form 2B • English',                'time' => 'Yesterday',  'tone' => 'green'],
            ],
        ];
    }

    public static function school(): array
    {
        return [
            'motto'   => 'Empowering learners for a brighter future',
            'code'    => '20400012',
            'phone'   => '+254 712 345 678',
            'email'   => 'admin@nairobisecondary.ac.ke',
            'address' => 'Ngara Road, Nairobi',
        ];
    }

    public static function notifications(): array
    {
        return [
            'count' => 2,
            'items' => [
                ['icon' => 'alert', 'tone' => 'orange', 'text' => '5 student records need review'],
                ['icon' => 'check', 'tone' => 'green',  'text' => 'Form 4 assessments completed'],
            ],
        ];
    }
}
