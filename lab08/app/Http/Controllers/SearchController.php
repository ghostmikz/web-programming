<?php

namespace App\Http\Controllers;

use App\Data\Students;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(): View
    {
        return view('search.index');
    }

    public function search(Request $request): View|RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'alpha_num'],
        ], [
            'code.required' => 'Оюутны кодыг заавал оруулна уу.',
            'code.alpha_num' => 'Зөвхөн тоо болон үсэг оруулна уу.',
        ]);

        $code = $request->input('code');
        $student = Students::find($code);

        if ($student === null) {
            return back()
                ->withErrors(['code' => 'Оюутны код олдсонгүй.'])
                ->withInput();
        }

        return view('search.index', [
            'student' => $student,
            'code' => $code,
        ]);
    }
}
