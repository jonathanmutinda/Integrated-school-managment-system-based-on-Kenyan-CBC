<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeStructure extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'academic_year',
        'grade',
        'stream',
        'student_category',
        'total_amount',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'published_at' => 'datetime',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FeeItem::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(FeePaymentSchedule::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(StudentFeeAssignment::class);
    }

    /**
     * Calculate the total fees for Term 1.
     */
    public function termOneTotal(): float
    {
        return (float) $this->items()
            ->where('term', 'Term 1')
            ->where('is_optional', false)
            ->sum('amount');
    }

    /**
     * Calculate the total fees for Term 2.
     */
    public function termTwoTotal(): float
    {
        return (float) $this->items()
            ->where('term', 'Term 2')
            ->where('is_optional', false)
            ->sum('amount');
    }

    /**
     * Calculate the total fees for Term 3.
     */
    public function termThreeTotal(): float
    {
        return (float) $this->items()
            ->where('term', 'Term 3')
            ->where('is_optional', false)
            ->sum('amount');
    }

    /**
     * Recalculate the annual fee total.
     */
    public function recalculateTotal(): void
    {
        $this->total_amount = $this->items()
            ->where('is_optional', false)
            ->sum('amount');

        $this->save();
    }
}
