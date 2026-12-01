<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            ['account_number' => 260405, 'account_name' => 'John', 'account_balance' => 250],
            ['account_number' => 425001, 'account_name' => 'Mick', 'account_balance' => 10],
            ['account_number' => 425002, 'account_name' => 'Anna', 'account_balance' => 100],
            ['account_number' => 2604548, 'account_name' => 'Bold', 'account_balance' => 500],
        ];

        foreach ($accounts as $account) {
            Account::updateOrCreate(
                ['account_number' => $account['account_number']],
                $account
            );
        }
    }
}
