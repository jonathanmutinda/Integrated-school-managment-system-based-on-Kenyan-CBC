<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeePayment extends Model
{
    protected $fillable = [
        'school_id',
        'student_id',
        'student_fee_assignment_id',
        'school_class_id',
        'fee_type',
        'amount_due',
        'amount_paid',
        'payment_date',
        'payment_method',
        'transaction_reference',
        'receipt_number',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount_due' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function feeAssignment(): BelongsTo
    {
        return $this->belongsTo(
            StudentFeeAssignment::class,
            'student_fee_assignment_id'
        );
    }

    public function itemAllocations(): HasMany
    {
        return $this->hasMany(
            FeePaymentAllocation::class,
            'fee_payment_id'
        );
    }

    public function getBalanceAttribute(): float
    {
        return (float) $this->amount_due - (float) $this->amount_paid;
    }
}
