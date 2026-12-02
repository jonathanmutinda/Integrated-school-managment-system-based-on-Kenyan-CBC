<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentFeeAssignment extends Model
{
    protected $fillable = [
        'school_id',
        'student_id',
        'fee_structure_id',
        'academic_year',
        'term',
        'total_amount',
        'balance_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'balance_amount' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeStructure(): BelongsTo
    {
        return $this->belongsTo(FeeStructure::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            FeePayment::class,
            'student_fee_assignment_id'
        );
    }

    public function feeItemAssignments(): HasMany
    {
        return $this->hasMany(
            StudentFeeItemAssignment::class,
            'student_fee_assignment_id'
        );
    }
}
