<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Brand shown in the sidebar and footer
    |--------------------------------------------------------------------------
    | The Figma design shows "Elimu" + a coloured "OS". Change it here.
    */
    'brand' => [
        'name'    => 'NAIROBI',
        'accent'  => 'SCHOOL',
        'tagline' => 'School Management',
    ],

    // Shown in the footer as "Contact support". Leave empty to hide the link.
    'support_email' => env('SUPPORT_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Demo mode
    |--------------------------------------------------------------------------
    | When true, every card is filled with the sample numbers from the Figma
    | design and tagged "SAMPLE". Use it to compare the Blade result with the
    | Figma design. Keep it false in production: real data only.
    */
    'demo' => env('ADMIN_DASHBOARD_DEMO', false),

    /*
    |--------------------------------------------------------------------------
    | Models used by the dashboard
    |--------------------------------------------------------------------------
    | Point these at YOUR models. A model is only used when its table has a
    | `school_id` column, so a School Admin can never see another school's data.
    | Set a value to null when the model does not exist yet; the card then shows
    | an empty state instead of inventing numbers.
    */
    'models' => [
        'school'   => \App\Models\School::class,
        'students' => \App\Models\Student::class,
        'teachers' => \App\Models\Teacher::class,
        'subjects' => \App\Models\Subject::class,
        'classes'  => \App\Models\SchoolClass::class,
    ],

    // Column names on the students table (only used if the column exists).
    'columns' => [
        'student_gender' => 'gender',
    ],
];
