<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    protected $fillable = [
        'school_id',
        'year',
        'start_date',
        'end_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function terms(): HasMany
    {
        return $this->hasMany(Term::class);
    }

    public function getStatusAttribute(): string
    {
        $today = now()->startOfDay();

        if ($today->lt($this->start_date->copy()->startOfDay())) {
            return 'upcoming';
        }

        if ($today->gt($this->end_date->copy()->startOfDay())) {
            return 'completed';
        }

        return 'current';
    }
}
