@extends('layouts.master')

@section('title', 'Transaction')

@section('content')
    <div class="header">
        <h1>TRANSACTION</h1>
    </div>

    <div class="card">
        <h2>Гүйлгээ хийх</h2>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->has('transaction'))
            <div class="alert-error">{{ $errors->first('transaction') }}</div>
        @endif

        <form method="POST" action="/transaction">
            @csrf
            <div class="field">
                <label for="transaction_from">Шилжүүлэх данс (хэнээс):</label>
                <input type="number" id="transaction_from" name="transaction_from" value="{{ old('transaction_from') }}">
                @error('transaction_from')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="transaction_to">Хүлээн авах данс (хэнд):</label>
                <input type="number" id="transaction_to" name="transaction_to" value="{{ old('transaction_to') }}">
                @error('transaction_to')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="transaction_amount">Гүйлгээний дүн:</label>
                <input type="number" id="transaction_amount" name="transaction_amount" value="{{ old('transaction_amount') }}">
                @error('transaction_amount')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="transaction_description">Гүйлгээний утга:</label>
                <input type="text" id="transaction_description" name="transaction_description" value="{{ old('transaction_description') }}">
                @error('transaction_description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Гүйлгээ хийх</button>
        </form>
    </div>
@endsection
