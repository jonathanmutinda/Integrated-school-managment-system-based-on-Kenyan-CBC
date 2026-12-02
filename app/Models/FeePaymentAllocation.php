<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePaymentAllocation extends Model
{
    protected $fillable = [
        'fee_payment_id',
        'student_fee_item_assignment_id',
        'amount_allocated',
    ];

    protected function casts(): array
    {
        return [
            'amount_allocated' => 'decimal:2',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(FeePayment::class, 'fee_payment_id');
    }

    public function studentFeeItemAssignment(): BelongsTo
    {
        return $this->belongsTo(
            StudentFeeItemAssignment::class,
            'student_fee_item_assignment_id'
        );
    }
}
