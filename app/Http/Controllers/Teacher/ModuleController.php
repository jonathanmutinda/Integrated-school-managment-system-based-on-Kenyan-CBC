<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ModuleController extends Controller
{
    /**
     * Validate and retrieve the authenticated teacher.
     */
    private function getTeacher()
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        abort_unless($teacher, 403, 'Teacher profile not found.');

        abort_unless(
            (int) $teacher->school_id === (int) $user->school_id,
            403,
            'Invalid school assignment.'
        );

        return $teacher;
    }

    /**
     * Display subjects allocated to the authenticated teacher.
     */
   
public function subjects(): \Illuminate\Contracts\View\View
{
    $teacher = $this->getTeacher();

    $subjects = $teacher->subjects()
        ->where('subjects.school_id', $teacher->school_id)
        ->orderBy('subjects.name')
        ->get();

    $rows = $subjects->map(function ($subject) {
        return [
            'code' => $subject->code,
            'name' => $subject->name,
            'category' => $subject->category ?? 'N/A',
            'grades' => implode(', ', $subject->grades ?? []),
            'status' => $subject->is_active ? 'Active' : 'Inactive',
        ];
    })->toArray();

    return view('teacher.modules.index', [
        'config' => [
            'title' => 'My Subjects',
            'description' => 'View the learning areas allocated to you.',
            'search' => 'Search my subjects...',
            'stats' => [
                [
                    'label' => 'Assigned Subjects',
                    'value' => $subjects->count(),
                ],
            ],
            'columns' => [
                'code' => 'Subject Code',
                'name' => 'Subject Name',
                'category' => 'Category',
                'grades' => 'Applicable Grades',
                'status' => 'Status',
            ],
            'rows' => $rows,
        ],
    ]);
}


    // These modules will be implemented in the next stages.

    public function classes()
    {
        abort(501, 'My Classes module is not implemented yet.');
    }

    public function students()
    {
        abort(501, 'My Students module is not implemented yet.');
    }

    public function assessments()
    {
        abort(501, 'My Assessments module is not implemented yet.');
    }

    public function history()
    {
        abort(501, 'Assessment History is not implemented yet.');
    }

    public function classPerformance()
    {
        abort(501, 'Class Performance is not implemented yet.');
    }

    public function studentPerformance()
    {
        abort(501, 'Student Performance is not implemented yet.');
    }

    public function cbcProgress()
    {
        abort(501, 'CBC Progress is not implemented yet.');
    }

    public function timetable()
    {
        abort(501, 'Timetable is not implemented yet.');
    }

    public function notifications()
    {
        abort(501, 'Notifications are not implemented yet.');
    }
}
