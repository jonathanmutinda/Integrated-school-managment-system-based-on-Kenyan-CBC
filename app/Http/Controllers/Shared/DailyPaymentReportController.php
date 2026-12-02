<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DailyPaymentReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        abort_unless($user && $user->school_id, 403, 'School access is required.');

        // Selected date; default to today.
        $selectedDate = $request->input('date', now()->toDateString());

        // Validate the date.
        $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $selectedDate = Carbon::parse($selectedDate)->toDateString();

        // Use the SAME fee_payments table as Payment History.
        $baseQuery = FeePayment::query()
            ->where('school_id', $user->school_id)
            ->whereDate('payment_date', $selectedDate);

        // Summary values from the same payment records.
        $receiptCount = (clone $baseQuery)->count();

        $totalCollected = (clone $baseQuery)->sum('amount_paid');

        // Payment receipts for the selected date.
        $payments = (clone $baseQuery)
            ->with(['student', 'schoolClass'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Select the correct dashboard layout and receipt routes.
        $role = $user->role;

        if ($role === 'accountant') {
            $dashboardLayout = 'accountant.layouts.app';
            $dailyReportRoute = 'accountant.payments.daily-report';
            $receiptRoute = 'accountant.payments.receipt';
            $printReceiptRoute = 'accountant.payments.receipt.print';
        } elseif ($role === 'admin') {
            $dashboardLayout = 'layouts.adminlte';
            $dailyReportRoute = 'admin.reports.daily-payments';
            $receiptRoute = 'admin.fee-payments.receipt';
            $printReceiptRoute = null;
       } elseif ($role === 'receptionist') {

    $dashboardLayout = 'reception.layouts.app';
    $dailyReportRoute = 'reception.reports.daily';
    $receiptRoute = 'reception.fees.receipt';
    $printReceiptRoute = 'reception.fees.receipt.print';

        } else {
            abort(403, 'You are not authorised to view this report.');
        }

        return view('shared.payments.daily-report', compact(
            'payments',
            'selectedDate',
            'receiptCount',
            'totalCollected',
            'dashboardLayout',
            'dailyReportRoute',
            'receiptRoute',
            'printReceiptRoute'
        ));
    }
}
