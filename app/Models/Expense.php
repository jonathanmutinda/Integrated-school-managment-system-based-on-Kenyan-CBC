<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'school_id',
        'expense_number',
        'expense_date',
        'category_account_id',
        'payment_account_id',
        'amount',
        'payee',
        'payment_method',
        'reference',
        'description',
        'journal_entry_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ChartOfAccount::class,
            'category_account_id'
        );
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(
            ChartOfAccount::class,
            'payment_account_id'
        );
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}
