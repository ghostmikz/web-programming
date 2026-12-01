@extends('layouts.master')

@section('title', 'Students')

@section('content')
    <div class="header">
        <h1>STUDENTS</h1>
    </div>

    <div class="card">
        <h2>Оюутны код</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Оюутны код</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $index => $student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><a href="/student/{{ $student['code'] }}">{{ $student['code'] }}</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
