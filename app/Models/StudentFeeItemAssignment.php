<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentFeeItemAssignment extends Model
{
    protected $fillable = [
        'student_fee_assignment_id',
        'fee_item_id',
        'amount_charged',
        'amount_paid',
        'balance_amount',
    ];

    protected function casts(): array
    {
        return [
            'amount_charged' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance_amount' => 'decimal:2',
        ];
    }

    public function feeAssignment(): BelongsTo
    {
        return $this->belongsTo(
            StudentFeeAssignment::class,
            'student_fee_assignment_id'
        );
    }

    public function feeItem(): BelongsTo
    {
        return $this->belongsTo(FeeItem::class);
    }

    public function paymentAllocations(): HasMany
    {
        return $this->hasMany(
            FeePaymentAllocation::class,
            'student_fee_item_assignment_id'
        );
    }
}
