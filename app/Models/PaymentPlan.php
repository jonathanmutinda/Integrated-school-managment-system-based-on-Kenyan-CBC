<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentPlan extends Model
{
    protected $fillable = [
        'school_id',
        'student_id',
        'student_fee_assignment_id',
        'created_by',
        'agreed_amount',
        'installment_count',
        'frequency',
        'first_payment_date',
        'final_due_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'agreed_amount' => 'decimal:2',
        'installment_count' => 'integer',
        'first_payment_date' => 'date',
        'final_due_date' => 'date',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeAssignment(): BelongsTo
    {
        return $this->belongsTo(
            StudentFeeAssignment::class,
            'student_fee_assignment_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(PaymentPlanInstallment::class)
            ->orderBy('installment_number');
    }

    public function getAmountPaidAttribute(): float
    {
        return (float) $this->installments()->sum('amount_paid');
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(
            0,
            (float) $this->agreed_amount - $this->amount_paid
        );
    }

    public function getProgressPercentageAttribute(): float
    {
        if ((float) $this->agreed_amount <= 0) {
            return 0;
        }

        return min(
            100,
            round(($this->amount_paid / (float) $this->agreed_amount) * 100, 1)
        );
    }

    public function updatePlanStatus(): void
    {
        if ($this->status === 'cancelled') {
            return;
        }

        $this->status = $this->remaining_amount <= 0
            ? 'completed'
            : 'active';

        $this->save();
    }
}
