<?php

namespace App\Http\Controllers;

use App\Data\Students;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('student.index', [
            'students' => Students::all(),
        ]);
    }

    public function show(string $id): View|Response
    {
        $student = Students::find($id);

        if ($student === null) {
            abort(404, 'Оюутны код олдсонгүй.');
        }

        return view('student.show', [
            'student' => $student,
        ]);
    }
}
