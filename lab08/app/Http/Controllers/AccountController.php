<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        return view('account.index', [
            'accounts' => Account::orderBy('account_number')->get(),
        ]);
    }

    public function show(int $accountNumber): View
    {
        $account = Account::where('account_number', $accountNumber)->firstOrFail();

        $transactions = Transaction::where('transaction_from', $accountNumber)
            ->orWhere('transaction_to', $accountNumber)
            ->orderBy('id')
            ->get();

        return view('account.show', [
            'account' => $account,
            'transactions' => $transactions,
        ]);
    }
}
