<?php

namespace App\Services\Accountant;

use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalPostingService
{
    public function post(
        JournalEntry $journal,
        int $schoolId,
        int $userId
    ): JournalEntry {
        return DB::transaction(function () use (
            $journal,
            $schoolId,
            $userId
        ) {
            $journal = JournalEntry::query()
                ->where('school_id', $schoolId)
                ->whereKey($journal->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($journal->status !== 'draft') {
                throw ValidationException::withMessages([
                    'journal' => 'Only draft journal entries can be posted.',
                ]);
            }

            $lines = $journal->lines()
                ->with('account')
                ->lockForUpdate()
                ->get();

            if ($lines->count() < 2) {
                throw ValidationException::withMessages([
                    'journal' => 'A journal must contain at least two lines.',
                ]);
            }

            $totalDebitCents = 0;
            $totalCreditCents = 0;

            foreach ($lines as $line) {
                $debit = $this->toCents($line->debit);
                $credit = $this->toCents($line->credit);

                if ($debit < 0 || $credit < 0) {
                    throw ValidationException::withMessages([
                        'journal' => 'Debit and credit amounts cannot be negative.',
                    ]);
                }

                // Each line must have one positive amount only.
                if (($debit > 0 && $credit > 0) ||
                    ($debit === 0 && $credit === 0)) {
                    throw ValidationException::withMessages([
                        'journal' => 'Each journal line must contain either a debit or a credit.',
                    ]);
                }

                $account = $line->account;

                if (!$account || (int) $account->school_id !== $schoolId) {
                    throw ValidationException::withMessages([
                        'journal' => 'A journal line contains an invalid account.',
                    ]);
                }

                if (!$account->is_active) {
                    throw ValidationException::withMessages([
                        'journal' => "Account {$account->code} is inactive.",
                    ]);
                }

                if (!$account->allow_manual_entries) {
                    throw ValidationException::withMessages([
                        'journal' => "Manual entries are not allowed for account {$account->code}.",
                    ]);
                }

                $totalDebitCents += $debit;
                $totalCreditCents += $credit;
            }

            if ($totalDebitCents !== $totalCreditCents) {
                throw ValidationException::withMessages([
                    'journal' => 'The journal is not balanced. Total debits must equal total credits.',
                ]);
            }

            $journal->update([
                'status' => 'posted',
                'posted_by' => $userId,
                'posted_at' => now(),
            ]);

            return $journal->fresh('lines.account');
        });
    }

    /**
     * Convert a decimal currency amount into integer cents.
     * This avoids floating-point comparisons.
     */
    private function toCents(mixed $amount): int
    {
        $value = number_format((float) $amount, 2, '.', '');

        [$whole, $fraction] = explode('.', $value);

        return ((int) $whole * 100) + (int) $fraction;
    }
}
