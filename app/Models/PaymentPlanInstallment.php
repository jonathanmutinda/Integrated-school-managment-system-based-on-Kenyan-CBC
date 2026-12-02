<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentPlanInstallment extends Model
{
    protected $fillable = [
        'payment_plan_id',
        'installment_number',
        'due_date',
        'amount_due',
        'amount_paid',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'installment_number' => 'integer',
        'due_date' => 'date',
        'amount_due' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(PaymentPlan::class);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(
            0,
            (float) $this->amount_due - (float) $this->amount_paid
        );
    }

    public function updateStatus(): void
    {
        if ($this->remaining_amount <= 0) {
            $this->status = 'paid';
            $this->paid_at ??= now();
        } elseif ((float) $this->amount_paid > 0) {
            $this->status = 'partial';
            $this->paid_at = null;
        } elseif ($this->due_date->isPast()) {
            $this->status = 'overdue';
            $this->paid_at = null;
        } else {
            $this->status = 'pending';
            $this->paid_at = null;
        }

        $this->save();

        $this->paymentPlan?->updatePlanStatus();
    }
}
