<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LessonPlan;

class HeadController extends Controller
{
    public function index()
    {
        return view('head.index');
    }

    public function index1()
    {
    $totalLessons = LessonPlan::count();

    $approvedLessons = LessonPlan::where('status', 'approved')
                        ->count();

    $pendingLessons = LessonPlan::where('status', 'pending')
                        ->count();

    $rejectedLessons = LessonPlan::where('status', 'rejected')
                        ->count();

    return view('head.index', compact(
        'totalLessons',
        'approvedLessons',
        'pendingLessons',
        'rejectedLessons'
    ));
}
}
