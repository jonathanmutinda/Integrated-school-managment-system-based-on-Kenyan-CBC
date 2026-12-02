<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeeCollectionController extends Controller
{
    private const METHODS = ['M-Pesa', 'Cash', 'Bank Transfer', 'Cheque'];

    public function create(): View
    {
        return view('reception.fees.create', [
            // TODO: Student::orderBy('name')->get(['id','name','admission_no'])
            'students' => [
                ['id' => 1, 'label' => 'Amina Otieno — KGA/2025/0148'],
                ['id' => 2, 'label' => 'Daniel Mwangi — KGA/2025/0147'],
                ['id' => 3, 'label' => 'Leila Hassan — KGA/2025/0146'],
                ['id' => 4, 'label' => 'Brian Kiptoo — KGA/2025/0145'],
                ['id' => 5, 'label' => 'Faith Wanjiku — KGA/2025/0144'],
            ],
            // TODO: Term::orderByDesc('start_date')->get()
            'terms'   => ['Term 2, 2025', 'Term 1, 2025'],
            'methods' => self::METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer'],                 // add: Rule::exists('students','id')
            'term'       => ['required', 'string', 'max:50'],
            'amount'     => ['required', 'numeric', 'min:1', 'max:10000000'],
            'method'     => ['required', Rule::in(self::METHODS)],
            'reference'  => ['nullable', 'string', 'max:60'],
            'paid_at'    => ['required', 'date', 'before_or_equal:today'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        // TODO: inside DB::transaction():
        //   1. generate next receipt number (lock the row to avoid duplicates)
        //   2. Payment::create($data + ['received_by' => $request->user()->id, 'receipt_no' => $receiptNo])
        //   3. update the student's fee balance
        $receiptNo = 'RCP-' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT); // placeholder

        return redirect()
            ->route('reception.fees.history')
            ->with('success', "Payment of KSh " . number_format($data['amount']) . " recorded. Receipt {$receiptNo} issued.");
    }

    public function history(): View
    {
        // TODO: Payment::with('student')->latest('paid_at')->paginate(20)
        return view('reception.fees.history', [
            'payments' => [
                ['receipt' => 'RCP-09284', 'student' => 'Daniel Mwangi', 'admission' => 'KGA/2025/0147', 'amount' => 12500, 'method' => 'M-Pesa', 'time' => '10:42 AM', 'status' => 'Paid'],
                ['receipt' => 'RCP-09283', 'student' => 'Faith Wanjiku', 'admission' => 'KGA/2025/0144', 'amount' => 8000,  'method' => 'Bank',   'time' => '09:55 AM', 'status' => 'Paid'],
                ['receipt' => 'RCP-09282', 'student' => 'Brian Kiptoo',  'admission' => 'KGA/2025/0145', 'amount' => 6300,  'method' => 'Cash',   'time' => '09:18 AM', 'status' => 'Paid'],
                ['receipt' => 'RCP-09281', 'student' => 'Amina Otieno',  'admission' => 'KGA/2025/0148', 'amount' => 10000, 'method' => 'M-Pesa', 'time' => '08:36 AM', 'status' => 'Paid'],
            ],
        ]);
    }
}
