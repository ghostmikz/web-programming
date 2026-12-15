<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Transaction::query()->delete();
        Account::query()->delete();

        Account::create(['account_number' => 1001, 'account_name' => 'John', 'account_balance' => 250]);
        Account::create(['account_number' => 1002, 'account_name' => 'Mick', 'account_balance' => 10]);
        Account::create(['account_number' => 1003, 'account_name' => 'Anna', 'account_balance' => 100]);
        Account::create(['account_number' => 1004, 'account_name' => 'Bold', 'account_balance' => 500]);
    }
}
