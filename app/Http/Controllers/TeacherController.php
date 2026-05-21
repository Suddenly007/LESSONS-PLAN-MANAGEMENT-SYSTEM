<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LessonPlan;


class TeacherController extends Controller
{

public function index()
{
    $userId = auth()->id();

    $myLessons = LessonPlan::where('user_id', $userId)->count();

    $approvedLessons = LessonPlan::where('user_id', $userId)
                        ->where('status', 'approved')
                        ->count();

    $pendingLessons = LessonPlan::where('user_id', $userId)
                        ->where('status', 'pending')
                        ->count();
    $rejectedLessons = LessonPlan::where('user_id', $userId)
                        ->where('status', 'rejected')
                        ->count();

    return view('teacher.first', compact(
        'myLessons',
        'approvedLessons',
        'pendingLessons',
        'rejectedLessons'
    ));
}
}
