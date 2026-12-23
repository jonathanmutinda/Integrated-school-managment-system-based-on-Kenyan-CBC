<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $teacher = $user->teacher;

        abort_unless($teacher, 403, 'Teacher profile not found.');

        abort_unless(
            $teacher->school_id === $user->school_id,
            403,
            'Invalid school assignment.'
        );

        return view('teacher.dashboard.index', [
           'teacher' => [
                  'name' => $user->name,
                  'greeting' => $user->name,
                  'subjects' => $teacher->subjects,
                  'assigned_class' => $teacher->assigned_class,
                  'employment_status' => $teacher->employment_status,
            ],

            'school' => [
                'name' => $user->school->name ?? 'My School',
                'term' => 'Current Academic Term',
            ],

            'timeOfDay' => now()->hour < 12
                ? 'morning'
                : (now()->hour < 17 ? 'afternoon' : 'evening'),

            'today' => now()->format('j F Y'),

            // Temporary empty data until database integration.
            'summary' => [],
            'quickActions' => [],
            'classes' => [],
            'assessments' => [],
            'students' => [],
            'cbc' => [],
            'timetable' => [],
            'notifications' => [],
        ]);
    }
}
=======
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
       return view('teacher.dashboard');
    }

}
>>>>>>> origin/main
