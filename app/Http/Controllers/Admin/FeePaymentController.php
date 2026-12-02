<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FeePaymentController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'Your account is not assigned to a school.');

        return (int) $schoolId;
    }

    private function formData(): array
    {
        $schoolId = $this->schoolId();

        return [
            'students' => Student::where('school_id', $schoolId)
                ->orderBy('admission_number')
                ->get(),

            'classes' => SchoolClass::where('school_id', $schoolId)
                ->where('is_active', true)
                ->orderBy('grade')
                ->orderBy('stream')
                ->get(),
        ];
    }

    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $query = FeePayment::with(['student', 'schoolClass'])
            ->where('school_id', $schoolId);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->whereHas('student', function ($studentQuery) use ($search) {
                $studentQuery->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('fee_type')) {
            $query->where('fee_type', $request->fee_type);
        }

        $payments = (clone $query)
            ->latest('payment_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totals = FeePayment::where('school_id', $schoolId)
            ->selectRaw('
                COALESCE(SUM(amount_due), 0) as total_due,
                COALESCE(SUM(amount_paid), 0) as total_paid
            ')
            ->first();

        return view('admin.fees.index', [
            'payments' => $payments,
            'totalDue' => (float) $totals->total_due,
            'totalPaid' => (float) $totals->total_paid,
            'totalBalance' => (float) $totals->total_due
                - (float) $totals->total_paid,
        ]);
    }

    public function create(): View
    {
        return view('admin.fees.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $schoolId = $this->schoolId();

        $validated = $this->validatePayment($request, $schoolId);

        FeePayment::create([
            ...$validated,
            'school_id' => $schoolId,
        ]);

        return redirect()
            ->route('admin.fee-payments.index')
            ->with('success', 'Fee payment recorded successfully.');
    }

    public function show(FeePayment $feePayment): View
    {
        $this->authorizePayment($feePayment);

        $feePayment->load(['student', 'schoolClass']);

        return view('admin.fees.show', compact('feePayment'));
    }

    public function edit(FeePayment $feePayment): View
    {
        $this->authorizePayment($feePayment);

        return view('admin.fees.edit', [
            'feePayment' => $feePayment,
            ...$this->formData(),
        ]);
    }

    public function update(
        Request $request,
        FeePayment $feePayment
    ): RedirectResponse {
        $this->authorizePayment($feePayment);

        $validated = $this->validatePayment(
            $request,
            $this->schoolId(),
            $feePayment->id
        );

        $feePayment->update($validated);

        return redirect()
            ->route('admin.fee-payments.index')
            ->with('success', 'Fee payment updated successfully.');
    }

    public function destroy(FeePayment $feePayment): RedirectResponse
    {
        $this->authorizePayment($feePayment);

        $feePayment->delete();

        return redirect()
            ->route('admin.fee-payments.index')
            ->with('success', 'Fee payment deleted successfully.');
    }

    private function authorizePayment(FeePayment $feePayment): void
    {
        abort_unless(
            $feePayment->school_id === $this->schoolId(),
            404
        );
    }

    private function validatePayment(
        Request $request,
        int $schoolId,
        ?int $paymentId = null
    ): array {
        return $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('school_id', $schoolId),
            ],
            'school_class_id' => [
                'required',
                'integer',
                Rule::exists('school_classes', 'id')
                    ->where('school_id', $schoolId)
                    ->where('is_active', true),
            ],
            'fee_type' => [
                'required',
                Rule::in(['Tuition', 'Activity', 'Transport', 'Boarding']),
            ],
            'amount_due' => ['required', 'numeric', 'min:0'],
            'amount_paid' => [
                'required',
                'numeric',
                'min:0',
                'lte:amount_due',
            ],
            'payment_date' => ['required', 'date'],
            'payment_method' => [
                'required',
                Rule::in(['M-Pesa', 'Bank Transfer', 'Cash']),
            ],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'receipt_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('fee_payments', 'receipt_number')
                    ->where('school_id', $schoolId)
                    ->ignore($paymentId),
            ],
        ]);
    }
}
