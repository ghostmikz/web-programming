<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        return view('transaction.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'transaction_from' => ['required', 'integer', 'min:1'],
            'transaction_to' => ['required', 'integer', 'min:1', 'different:transaction_from'],
            'transaction_amount' => ['required', 'integer', 'min:1'],
            'transaction_description' => ['required', 'string', 'max:50'],
        ], [
            'transaction_from.required' => 'Хэнээс дансны дугаараа оруулна уу.',
            'transaction_from.integer' => 'Хэнээс дансны дугаар зөвхөн тоо байх ёстой.',
            'transaction_from.min' => 'Хэнээс дансны дугаар буруу байна.',
            'transaction_to.required' => 'Хэнд дансны дугаараа оруулна уу.',
            'transaction_to.integer' => 'Хэнд дансны дугаар зөвхөн тоо байх ёстой.',
            'transaction_to.min' => 'Хэнд дансны дугаар буруу байна.',
            'transaction_to.different' => 'Ижил данс руу шилжүүлэг хийх боломжгүй.',
            'transaction_amount.required' => 'Гүйлгээний дүнг оруулна уу.',
            'transaction_amount.integer' => 'Гүйлгээний дүн зөвхөн бүхэл тоо байх ёстой.',
            'transaction_amount.min' => 'Гүйлгээний дүн 1-ээс бага байж болохгүй.',
            'transaction_description.required' => 'Гүйлгээний утгыг оруулна уу.',
            'transaction_description.max' => 'Гүйлгээний утга 50 тэмдэгтээс хэтэрч болохгүй.',
        ]);

        $error = DB::transaction(function () use ($data) {
            // Lock both rows in one query, always in the same order, so two opposite
            // transfers running at once cannot wait on each other forever (deadlock).
            $accounts = Account::whereIn('account_number', [$data['transaction_from'], $data['transaction_to']])
                ->orderBy('account_number')
                ->lockForUpdate()
                ->get()
                ->keyBy('account_number');

            $from = $accounts->get((int) $data['transaction_from']);
            $to = $accounts->get((int) $data['transaction_to']);

            if ($from === null) {
                return 'Хэнээс дансны дугаар олдсонгүй.';
            }

            if ($to === null) {
                return 'Хэнд дансны дугаар олдсонгүй.';
            }

            if ($from->account_balance < $data['transaction_amount']) {
                return 'Дансны үлдэгдэл хүрэлцэхгүй байна.';
            }

            $from->decrement('account_balance', $data['transaction_amount']);
            $to->increment('account_balance', $data['transaction_amount']);

            Transaction::create([
                'transaction_from' => $data['transaction_from'],
                'transaction_to' => $data['transaction_to'],
                'transaction_amount' => $data['transaction_amount'],
                'transaction_description' => $data['transaction_description'],
            ]);

            return null;
        });

        if ($error !== null) {
            return back()
                ->withErrors(['transaction' => $error])
                ->withInput();
        }

        return redirect('/transaction')->with('success', 'Гүйлгээ амжилттай хийгдлээ.');
    }
}
