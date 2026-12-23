<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
use App\Support\AdminUi;
use App\Support\DashboardDemo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * School Admin dashboard.
 *
 * Authorisation lives in routes/web.php (auth + role:admin). Data isolation
 * lives here: every query goes through scoped(), which only returns a query
 * when the table has a `school_id` column, and always filters by the signed-in
 * user's school_id.
 *
 * Anything the database cannot provide yet is returned as null; the Blade
 * view then renders an empty state. Nothing is invented.
 */
class DashboardController extends Controller
{
    private int|string $schoolId;

    private bool $demo;

    public function index(Request $request): View
    {
        $user = $request->user();

        abort_if(blank($user->school_id), 403, 'Your account is not linked to a school.');

        $this->schoolId = $user->school_id;
        $this->demo     = (bool) config('admin_dashboard.demo');

        $hour     = now()->hour;
        $greeting = $hour < 12 ? 'morning' : ($hour < 17 ? 'afternoon' : 'evening');

        return view('admin.dashboard', [
            'dash' => [
                'greeting'    => $greeting,
                'firstName'   => Str::before(trim($user->name), ' '),
                'dateLine'    => Str::upper(now()->translatedFormat('l, d F Y')),
                'schoolName'  => AdminUi::schoolName(),
                'year'        => now()->year,
                'term'        => $this->demo ? 'Term 3' : null,
                'termEndsIn'  => $this->demo ? '46 days' : null,

                'stats'       => $this->stats(),
                'students'    => $this->demo ? DashboardDemo::students() : $this->studentOverview(),
                'attention'   => $this->demo ? DashboardDemo::attention() : null,
                'academic'    => $this->demo ? DashboardDemo::academic() : null,
                'attendance'  => $this->demo ? DashboardDemo::attendance() : null,
                'teachers'    => $this->demo ? DashboardDemo::teachers() : null,
                'fees'        => $this->demo ? DashboardDemo::fees() : null,
                'admissions'  => $this->demo ? DashboardDemo::admissions() : $this->recentAdmissions(),
                'activity'    => $this->demo ? DashboardDemo::activity() : null,
                'school'      => $this->schoolProfile(),
            ],
        ]);
    }

    /* ------------------------------------------------------------------ */

    /** A query on one of the configured models, limited to the user's school. */
    private function scoped(string $key): ?Builder
    {
        $class = config("admin_dashboard.models.{$key}");

        if (! $class || ! class_exists($class)) {
            return null;
        }

        /** @var Model $model */
        $model = new $class;
        $table = $model->getTable();

        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'school_id')) {
            return null;
        }

        return $class::query()->where($model->qualifyColumn('school_id'), $this->schoolId);
    }

    private function count(string $key): ?int
    {
        return $this->scoped($key)?->count();
    }

    private function stats(): array
    {
        // key => [label, icon, tone, link label, route, meta for real counts]
        $definitions = [
            'students'   => ['Total Students',   'students',   'blue',   'View students',   'admin.students.index',    'Registered students'],
            'teachers'   => ['Teachers',         'teachers',   'violet', 'Manage teachers', 'admin.teachers.index',    'Registered teachers'],
            'classes'    => ['Classes',          'school',     'cyan',   'View classes',    'admin.classes.index',     'Active classes'],
            'subjects'   => ['Subjects',         'book',       'orange', 'Manage subjects', 'admin.subjects.index',    'Offered subjects'],
            'attendance' => ['Attendance Today', 'attendance', 'green',  'View attendance', 'admin.attendance.students', null],
            'fees'       => ['Outstanding Fees', 'wallet',     'red',    'Follow up',       'admin.fees.outstanding',  null],
        ];

        $demoStats = $this->demo ? DashboardDemo::stats() : [];
        $cards     = [];

        foreach ($definitions as $key => [$label, $icon, $tone, $action, $route, $meta]) {
            $card = [
                'label' => $label, 'icon' => $icon, 'tone' => $tone, 'action' => $action, 'route' => $route,
                'trend' => null, 'trendTone' => null, 'sample' => false,
            ];

            if ($this->demo) {
                $card = array_merge($card, $demoStats[$key]);
            } elseif ($meta !== null && ($count = $this->count($key)) !== null) {
                $card += ['value' => number_format($count), 'meta' => $meta];
            } else {
                $card += ['value' => '—', 'meta' => 'Not tracked yet'];
            }

            $cards[] = $card;
        }

        return $cards;
    }

    private function studentOverview(): ?array
    {
        $query = $this->scoped('students');

        if (! $query) {
            return null;
        }

        $model = $query->getModel();
        $table = $model->getTable();
        $total = (clone $query)->count();

        $pct = fn (?int $n) => ($n === null || $total === 0) ? 'Not available' : number_format($n / $total * 100, 1).'% of total';

        $male = $female = null;
        $genderColumn = config('admin_dashboard.columns.student_gender');

        if ($genderColumn && Schema::hasColumn($table, $genderColumn)) {
            $wrapped = $query->getQuery()->getGrammar()->wrap($table.'.'.$genderColumn);
            $male    = (clone $query)->whereRaw("LOWER({$wrapped}) IN (?, ?)", ['male', 'm'])->count();
            $female  = (clone $query)->whereRaw("LOWER({$wrapped}) IN (?, ?)", ['female', 'f'])->count();
        }

        $newThisMonth = null;
        $createdAt    = $model->getCreatedAtColumn();

        if ($createdAt && Schema::hasColumn($table, $createdAt)) {
            $newThisMonth = (clone $query)->where($table.'.'.$createdAt, '>=', now()->startOfMonth())->count();
        }

        return [
            'sample'  => false,
            'metrics' => [
                ['label' => 'Total students',  'value' => number_format($total),                      'note' => 'Registered students', 'tone' => null],
                ['label' => 'Male students',   'value' => $male === null ? '—' : number_format($male),     'note' => $pct($male),   'tone' => null],
                ['label' => 'Female students', 'value' => $female === null ? '—' : number_format($female), 'note' => $pct($female), 'tone' => null],
                ['label' => 'New admissions',  'value' => $newThisMonth === null ? '—' : number_format($newThisMonth), 'note' => 'Added this month', 'tone' => $newThisMonth ? 'positive' : null],
                ['label' => 'Transfers',       'value' => '—', 'note' => 'Not tracked yet', 'tone' => null],
                ['label' => 'Inactive',        'value' => '—', 'note' => 'Not tracked yet', 'tone' => null],
            ],
            // Needs a student -> class/form relationship; see MISSING DATABASE REQUIREMENTS.
            'byForm'  => null,
        ];
    }

    private function recentAdmissions(): ?array
    {
        $query = $this->scoped('students');

        if (! $query) {
            return null;
        }

        $rows = $query->orderByDesc($query->getModel()->getKeyName())->limit(4)->get()
            ->map(function (Model $student) {
                $status = AdminUi::pick($student, ['status']);
                $name   = AdminUi::pick($student, ['name', 'full_name'])
                    ?? trim((string) $student->getAttribute('first_name').' '.(string) $student->getAttribute('last_name'));

                return [
                    'number'   => AdminUi::pick($student, ['admission_number', 'admission_no', 'adm_no']) ?? '—',
                    'name'     => $name !== '' ? $name : '—',
                    'class'    => AdminUi::pick($student, ['class_name', 'form', 'grade', 'stream']) ?? '—',
                    'date'     => $student->created_at?->format('d M Y') ?? '—',
                    'guardian' => AdminUi::pick($student, ['guardian_name', 'parent_name', 'guardian']) ?? '—',
                    'status'   => $status ? Str::ucfirst($status) : '—',
                    'tone'     => in_array(Str::lower((string) $status), ['admitted', 'active', 'enrolled'], true) ? 'green' : 'orange',
                ];
            })->all();

        return ['sample' => false, 'rows' => $rows];
    }

    private function schoolProfile(): array
    {
        $school   = AdminUi::school();
        $fallback = $this->demo ? DashboardDemo::school() : [];
        $name     = AdminUi::schoolName();

        return [
            'name'     => $name,
            'initials' => AdminUi::initials($name),
            'motto'    => AdminUi::pick($school, ['motto', 'tagline']) ?? ($fallback['motto'] ?? null),
            'code'     => AdminUi::pick($school, ['code', 'school_code', 'knec_code']) ?? ($fallback['code'] ?? null),
            'phone'    => AdminUi::pick($school, ['phone', 'phone_number', 'telephone']) ?? ($fallback['phone'] ?? null),
            'email'    => AdminUi::pick($school, ['email', 'school_email']) ?? ($fallback['email'] ?? null),
            'address'  => AdminUi::pick($school, ['address', 'location']) ?? ($fallback['address'] ?? null),
            'period'   => now()->year.($this->demo ? ' • Term 3' : ''),
        ];
=======
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        return view('admin.dashboard');
>>>>>>> origin/main
    }
}
