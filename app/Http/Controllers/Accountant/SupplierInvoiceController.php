<?php

namespace App\Http\Controllers\Accountant;

use App\Models\Supplier;
use App\Models\SupplierInvoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierInvoiceController extends AccountantController
{
    /**
     * Display supplier invoices.
     */
    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');

        $query = SupplierInvoice::where('school_id', $schoolId)
            ->with('supplier');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('supplier_code', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($status, ['unpaid', 'partial', 'paid', 'overdue'], true)) {
            if ($status === 'overdue') {
                $query->where('balance_amount', '>', 0)
                    ->whereNotNull('due_date')
                    ->whereDate('due_date', '<', now()->toDateString());
            } else {
                $query->where('status', $status);
            }
        }

        $invoices = $query->latest('invoice_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalInvoices = SupplierInvoice::where('school_id', $schoolId)
            ->count();

        $totalAmount = SupplierInvoice::where('school_id', $schoolId)
            ->sum('total_amount');

        $totalPaid = SupplierInvoice::where('school_id', $schoolId)
            ->sum('amount_paid');

        $totalOutstanding = SupplierInvoice::where('school_id', $schoolId)
            ->sum('balance_amount');

        $overdueAmount = SupplierInvoice::where('school_id', $schoolId)
            ->where('balance_amount', '>', 0)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->sum('balance_amount');

        return view('accountant.supplier-invoices.index', compact(
            'invoices',
            'search',
            'status',
            'totalInvoices',
            'totalAmount',
            'totalPaid',
            'totalOutstanding',
            'overdueAmount'
        ));
    }

    /**
     * Show invoice registration form.
     */
    public function create(): View
    {
        $suppliers = Supplier::where('school_id', $this->schoolId())
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('accountant.supplier-invoices.create', compact('suppliers'));
    }

    /**
     * Store a new supplier invoice.
     */
    public function store(Request $request): RedirectResponse
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'supplier_id' => [
                'required',
                'integer',
                Rule::exists('suppliers', 'id')
                    ->where('school_id', $schoolId)
                    ->where('status', 'active'),
            ],
            'invoice_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('supplier_invoices', 'invoice_number')
                    ->where('school_id', $schoolId),
            ],
            'reference' => ['nullable', 'string', 'max:100'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],
            'description' => ['required', 'string', 'max:255'],
            'subtotal' => ['required', 'numeric', 'min:0.01'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $subtotal = round((float) $validated['subtotal'], 2);
        $taxAmount = round((float) ($validated['tax_amount'] ?? 0), 2);
        $totalAmount = round($subtotal + $taxAmount, 2);

        SupplierInvoice::create([
            'school_id' => $schoolId,
            'supplier_id' => $validated['supplier_id'],
            'invoice_number' => $validated['invoice_number'],
            'reference' => $validated['reference'] ?? null,
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? null,
            'description' => $validated['description'],
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'amount_paid' => 0,
            'balance_amount' => $totalAmount,
            'status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('accountant.supplier-invoices.index')
            ->with('success', 'Supplier invoice recorded successfully.');
    }

    /**
     * Show an individual invoice.
     */
    public function show(int $id): View
    {
        $invoice = SupplierInvoice::where('school_id', $this->schoolId())
            ->with(['supplier', 'payments.recorder', 'creator'])
            ->findOrFail($id);

        return view('accountant.supplier-invoices.show', compact('invoice'));
    }

    /**
     * Find an invoice belonging to the current school.
     */
    private function findInvoice(int $id): SupplierInvoice
    {
        return SupplierInvoice::where('school_id', $this->schoolId())
            ->findOrFail($id);
    }
}
