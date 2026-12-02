<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $now = now();
        $firstName = explode(' ', $request->user()?->name ?? 'Nadia Kamau')[0];

        return view('reception.index', [
            'greeting'      => $now->hour < 12 ? 'Good morning' : ($now->hour < 17 ? 'Good afternoon' : 'Good evening'),
            'firstName'     => $firstName,
            'today'         => $now,
            'pendingTasks'  => 4,
            'stats'         => $this->stats(),
            'activities'    => $this->recentActivity(),
            'payments'      => $this->todaysPayments(),
        ]);
    }

    /**
     * TODO: replace the demo values below with real queries, e.g.
     *   Student::count(), Student::whereBetween('admitted_at', [...])->count(),
     *   Payment::whereDate('paid_at', today())->sum('amount'), etc.
     */
    private function stats(): array
    {
        return [
            ['icon' => 'bi-people',          'tone' => 'primary', 'label' => 'Total Students',        'value' => number_format(1284),        'note' => '+24 this term',  'trend' => 'up'],
            ['icon' => 'bi-person-plus',     'tone' => 'success', 'label' => 'New Admissions',        'value' => number_format(48),          'note' => '+8 this week',   'trend' => 'up'],
            ['icon' => 'bi-wallet2',         'tone' => 'purple',  'label' => 'Fees Collected Today',  'value' => 'KSh ' . number_format(186500), 'note' => '12 transactions', 'trend' => 'neutral'],
            ['icon' => 'bi-exclamation-triangle', 'tone' => 'warning', 'label' => 'Outstanding Balance', 'value' => 'KSh ' . number_format(428300), 'note' => '86 students', 'trend' => 'warning'],
        ];
    }

    /** TODO: pull from an activity log / audit table. */
    private function recentActivity(): array
    {
        return [
            ['icon' => 'bi-person-plus', 'tone' => 'primary', 'title' => 'New student admitted',   'detail' => 'Amina Otieno • Grade 7 North',  'time' => '18 minutes ago'],
            ['icon' => 'bi-wallet2',     'tone' => 'success', 'title' => 'Fee payment recorded',   'detail' => 'KSh 12,500 • Daniel Mwangi',    'time' => '36 minutes ago'],
            ['icon' => 'bi-receipt',     'tone' => 'purple',  'title' => 'Receipt RCP-09283 issued','detail' => 'KSh 8,000 • Faith Wanjiku',    'time' => '1 hour ago'],
            ['icon' => 'bi-pencil',      'tone' => 'warning', 'title' => 'Student record updated', 'detail' => 'Brian Kiptoo • Guardian details','time' => '2 hours ago'],
        ];
    }

    /** TODO: Payment::with('student')->whereDate('paid_at', today())->latest()->take(3)->get() */
    private function todaysPayments()
    {
    return \App\Models\FeePayment::query()
        ->with(['student', 'schoolClass'])
        ->where('school_id', auth()->user()->school_id)
        ->latest('payment_date')
        ->latest('id')
        ->take(5)
        ->get();
   }
}
