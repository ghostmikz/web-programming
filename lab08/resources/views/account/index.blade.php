@extends('layouts.master')

@section('title', 'Accounts')

@section('content')
    <div class="header">
        <h1>ACCOUNTS</h1>
    </div>

    <div class="card">
        <h2>Бүх данс</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Дансны дугаар</th>
                    <th>Дансны нэр</th>
                    <th>Дансны үлдэгдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $index => $account)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><a href="/account/{{ $account->account_number }}">{{ $account->account_number }}</a></td>
                        <td>{{ $account->account_name }}</td>
                        <td>{{ $account->account_balance }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">Данс олдсонгүй.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
