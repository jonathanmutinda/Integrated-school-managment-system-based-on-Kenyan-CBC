<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Term extends Model
{
    protected $fillable = [
        'school_id',
        'academic_year_id',
        'name',
        'term_number',
        'start_date',
        'end_date',
        'mid_term_start',
        'mid_term_end',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'term_number' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'mid_term_start' => 'date',
            'mid_term_end' => 'date',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function getStatusAttribute(): string
    {
        $today = Carbon::today();

        if ($today->lt($this->start_date)) {
            return 'upcoming';
        }

        if ($today->gt($this->end_date)) {
            return 'completed';
        }

        return 'current';
    }
}
