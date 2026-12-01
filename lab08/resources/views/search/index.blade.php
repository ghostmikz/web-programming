@extends('layouts.master')

@section('title', 'Search')

@section('content')
    <div class="header">
        <h1>STUDENTS</h1>
    </div>

    <div class="card">
        <h2>Оюутны кодоор хайх</h2>

        <form method="POST" action="/search">
            @csrf
            <div class="field">
                <label for="code">Оюутны код оруулах:</label>
                <input type="text" id="code" name="code" value="{{ old('code', $code ?? '') }}">
                @error('code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit">Хайх</button>
        </form>

        @isset($student)
            <div style="margin-top: 20px;">
                <div class="muted">Хайлтын үр дүн:</div>
                <p>
                    <a href="/student/{{ $student['code'] }}">{{ $student['code'] }}</a>
                    {{ $student['first_name'] }} {{ $student['age'] }}
                </p>
            </div>
        @endisset
    </div>
@endsection
