<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePaymentSchedule extends Model
{
    protected $fillable = [
    'fee_structure_id',
    'term',
    'name',
    'percentage',
    'due_date',
];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function feeStructure(): BelongsTo
    {
        return $this->belongsTo(FeeStructure::class);
    }
}
