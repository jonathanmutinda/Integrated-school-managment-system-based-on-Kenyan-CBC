<?php

namespace App\Http\Controllers\Accountant;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierController extends AccountantController
{
    /**
     * Display all suppliers belonging to the accountant's school.
     */
    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');

        $query = Supplier::where('school_id', $schoolId);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('supplier_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $suppliers = $query->withCount('invoices')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalSuppliers = Supplier::where('school_id', $schoolId)->count();

        $activeSuppliers = Supplier::where('school_id', $schoolId)
            ->where('status', 'active')
            ->count();

        $inactiveSuppliers = Supplier::where('school_id', $schoolId)
            ->where('status', 'inactive')
            ->count();

        return view('accountant.suppliers.index', compact(
            'suppliers',
            'search',
            'status',
            'totalSuppliers',
            'activeSuppliers',
            'inactiveSuppliers'
        ));
    }

    /**
     * Show the supplier registration form.
     */
    public function create(): View
    {
        return view('accountant.suppliers.create');
    }

    /**
     * Store a new supplier.
     */
    public function store(Request $request): RedirectResponse
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'supplier_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('suppliers', 'supplier_code')
                    ->where('school_id', $schoolId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'tax_pin' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['school_id'] = $schoolId;
        $validated['status'] = 'active';

        Supplier::create($validated);

        return redirect()
            ->route('accountant.suppliers.index')
            ->with('success', 'Supplier registered successfully.');
    }

    /**
     * Show the supplier editing form.
     */
    public function edit(int $id): View
    {
        $supplier = $this->findSupplier($id);

        return view('accountant.suppliers.edit', compact('supplier'));
    }

    /**
     * Update supplier information.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $schoolId = $this->schoolId();
        $supplier = $this->findSupplier($id);

        $validated = $request->validate([
            'supplier_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('suppliers', 'supplier_code')
                    ->where('school_id', $schoolId)
                    ->ignore($supplier->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'tax_pin' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('accountant.suppliers.index')
            ->with('success', 'Supplier information updated successfully.');
    }

    /**
     * Activate or deactivate a supplier.
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $supplier = $this->findSupplier($id);

        $supplier->update([
            'status' => $supplier->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return redirect()
            ->route('accountant.suppliers.index')
            ->with('success', 'Supplier status updated successfully.');
    }

    /**
     * Find a supplier belonging to the current school.
     */
    private function findSupplier(int $id): Supplier
    {
        return Supplier::where('school_id', $this->schoolId())
            ->findOrFail($id);
    }
}
