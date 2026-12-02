<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\School;
use Illuminate\Database\Seeder;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // ASSETS
            ['1000', 'ASSETS', 'asset', null, 'debit', null, true],
            ['1100', 'Current Assets', 'asset', 'current_asset', 'debit', '1000', true],
            ['1110', 'Cash on Hand', 'asset', 'cash', 'debit', '1100', false],
            ['1120', 'Bank Account', 'asset', 'bank', 'debit', '1100', false],
            ['1130', 'M-Pesa Account', 'asset', 'mobile_money', 'debit', '1100', false],
            ['1140', 'Fee Receivables', 'asset', 'receivables', 'debit', '1100', false],

            ['1200', 'Non-Current Assets', 'asset', 'non_current_asset', 'debit', '1000', true],
            ['1210', 'Furniture and Equipment', 'asset', 'fixed_asset', 'debit', '1200', false],
            ['1220', 'Computers and ICT Equipment', 'asset', 'fixed_asset', 'debit', '1200', false],

            // LIABILITIES
            ['2000', 'LIABILITIES', 'liability', null, 'credit', null, true],
            ['2100', 'Current Liabilities', 'liability', 'current_liability', 'credit', '2000', true],
            ['2110', 'Accounts Payable', 'liability', 'payables', 'credit', '2100', false],
            ['2120', 'Salaries Payable', 'liability', 'current_liability', 'credit', '2100', false],
            ['2130', 'Fees Received in Advance', 'liability', 'deferred_income', 'credit', '2100', false],

            ['2200', 'Long-Term Liabilities', 'liability', 'long_term_liability', 'credit', '2000', true],
            ['2210', 'Loans Payable', 'liability', 'loan', 'credit', '2200', false],

            // EQUITY / FUNDS
            ['3000', 'EQUITY AND SCHOOL FUNDS', 'equity', null, 'credit', null, true],
            ['3100', 'Accumulated Fund Balance', 'equity', 'accumulated_funds', 'credit', '3000', false],
            ['3200', 'Current Year Surplus or Deficit', 'equity', 'current_year_result', 'credit', '3000', false],

            // INCOME
            ['4000', 'INCOME', 'income', null, 'credit', null, true],
            ['4100', 'Tuition Fee Income', 'income', 'school_fees', 'credit', '4000', false],
            ['4110', 'Admission and Registration Income', 'income', 'admission_fees', 'credit', '4000', false],
            ['4120', 'Transport Income', 'income', 'other_income', 'credit', '4000', false],
            ['4130', 'Other School Income', 'income', 'other_income', 'credit', '4000', false],

            // EXPENSES
            ['5000', 'EXPENSES', 'expense', null, 'debit', null, true],
            ['5100', 'Staff Salaries and Wages', 'expense', 'staff_costs', 'debit', '5000', false],
            ['5110', 'Utilities', 'expense', 'operating_expense', 'debit', '5000', false],
            ['5120', 'Learning Materials', 'expense', 'operating_expense', 'debit', '5000', false],
            ['5130', 'Repairs and Maintenance', 'expense', 'operating_expense', 'debit', '5000', false],
            ['5140', 'Transport Expenses', 'expense', 'operating_expense', 'debit', '5000', false],
            ['5150', 'Administrative Expenses', 'expense', 'operating_expense', 'debit', '5000', false],
        ];

        School::query()
            ->select('id')
            ->chunkById(100, function ($schools) use ($accounts) {
                foreach ($schools as $school) {
                    $createdAccounts = [];

                    foreach ($accounts as $account) {
                        [
                            $code,
                            $name,
                            $type,
                            $subType,
                            $normalBalance,
                            $parentCode,
                            $isControl,
                        ] = $account;

                        $parentId = $parentCode
                            ? ($createdAccounts[$parentCode]
                                ?? ChartOfAccount::query()
                                    ->where('school_id', $school->id)
                                    ->where('code', $parentCode)
                                    ->value('id'))
                            : null;

                        $created = ChartOfAccount::firstOrCreate(
                            [
                                'school_id' => $school->id,
                                'code' => $code,
                            ],
                            [
                                'name' => $name,
                                'account_type' => $type,
                                'sub_type' => $subType,
                                'normal_balance' => $normalBalance,
                                'parent_id' => $parentId,
                                'is_control' => $isControl,
                                'allow_manual_entries' => !$isControl,
                                'is_active' => true,
                                'description' => $name,
                            ]
                        );

                        $createdAccounts[$code] = $created->id;
                    }
                }
            });
    }
}
