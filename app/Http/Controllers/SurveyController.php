<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Survey;

class SurveyController extends Controller
{
    public function create()
    {
    return view('teacher.surveys.create');
    }

    public function create2()
    {
    return view('head.surveys.create');
    }

    public function store(Request $request)
    {
    $request->validate([
        'ease_of_use' => 'required',
        'system_performance' => 'required',
        'usefulness' => 'required',
    ]);

    Survey::create([
        'user_id' => auth()->id(),
        'ease_of_use' => $request->ease_of_use,
        'system_performance' => $request->system_performance,
        'usefulness' => $request->usefulness,
        'feedback' => $request->feedback,
    ]);

    return back()->with('success','Survey submitted successfully');
    }

    public function store2(Request $request)
    {
    $request->validate([
        'ease_of_use' => 'required',
        'system_performance' => 'required',
        'usefulness' => 'required',
    ]);

    Survey::create([
        'user_id' => auth()->id(),
        'ease_of_use' => $request->ease_of_use,
        'system_performance' => $request->system_performance,
        'usefulness' => $request->usefulness,
        'feedback' => $request->feedback,
    ]);

    return back()->with('success','Survey submitted successfully');
    }

}
