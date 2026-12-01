@extends('layouts.master')

@section('title', 'Account ' . $account->account_number)

@section('content')
    <div class="header">
        <h1>TRANSACTIONS</h1>
        <a href="/account">Back to accounts</a>
    </div>

    <div class="card">
        <h2>Данс {{ $account->account_number }} ({{ $account->account_name }}, үлдэгдэл {{ $account->account_balance }})</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Хэнээс</th>
                    <th>Хэнд</th>
                    <th>Гүйлгээний дүн</th>
                    <th>Гүйлгээний утга</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $index => $transaction)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $transaction->transaction_from }}</td>
                        <td>{{ $transaction->transaction_to }}</td>
                        <td>{{ $transaction->transaction_amount }}</td>
                        <td>{{ $transaction->transaction_description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Гүйлгээ байхгүй байна.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
