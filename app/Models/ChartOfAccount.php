<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    protected $fillable = [
        'school_id',
        'code',
        'name',
        'account_type',
        'sub_type',
        'normal_balance',
        'parent_id',
        'description',
        'is_control',
        'allow_manual_entries',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_control' => 'boolean',
            'allow_manual_entries' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            ChartOfAccount::class,
            'parent_id'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            ChartOfAccount::class,
            'parent_id'
        );
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(
            JournalEntryLine::class,
            'account_id'
        );
    }
}
