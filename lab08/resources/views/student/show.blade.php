@extends('layouts.master')

@section('title', 'Student ' . $student['code'])

@section('content')
    <div class="header">
        <h1>STUDENT DETAILS</h1>
        <a href="/student">Back to list</a>
    </div>

    <div class="card">
        <h2>{{ $student['code'] }}</h2>
        <div class="detail-grid">
            <div>Код</div><div>{{ $student['code'] }}</div>
            <div>Овог</div><div>{{ $student['last_name'] }}</div>
            <div>Нэр</div><div>{{ $student['first_name'] }}</div>
            <div>Нас</div><div>{{ $student['age'] }}</div>
            <div>Хүйс</div><div>{{ $student['gender'] }}</div>
            <div>Утас</div><div>{{ $student['phone'] }}</div>
            <div>Хаяг</div><div>{{ $student['address'] }}</div>
        </div>
    </div>
@endsection
