<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\LessonPlanController;
use App\Http\Controllers\HeadController;
use App\Http\Controllers\SurveyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

Route::get('/admin/create-user', [AdminController::class, 'create'])
    ->name('admin.create.user')
    ->middleware(['auth', 'role:admin']);

Route::post('/admin/store-user', [AdminController::class, 'store'])
    ->name('admin.store.user')
    ->middleware(['auth', 'role:admin']);

Route::delete('/admin/user/{id}', [AdminController::class, 'destroy'])
    ->name('admin.delete.user')
    ->middleware(['auth', 'role:admin']);

Route::get('/admin/user/{id}/edit', [AdminController::class, 'edit'])
    ->name('admin.edit.user')
    ->middleware(['auth', 'role:admin']);

Route::put('/admin/user/{id}', [AdminController::class, 'update'])
    ->name('admin.update.user')
    ->middleware(['auth', 'role:admin']);

Route::get('/admin/surveys',[AdminController::class,'index2'])->name('admin.surveys')
    ->middleware(['auth', 'role:admin']);


Route::get('/teacher', [TeacherController::class, 'index'])
    ->middleware(['auth', 'role:teacher']);

Route::middleware(['auth', 'role:teacher'])->group(function () {

    Route::get('/teacher/lessons', [LessonPlanController::class, 'index'])->name('teacher.lessons');
    Route::get('/teacher/lessons/create', [LessonPlanController::class, 'create'])->name('teacher.lessons.create');
    Route::post('/teacher/lessons/store', [LessonPlanController::class, 'store'])->name('teacher.lessons.store');
    Route::get('/teacher/lessons/{id}/edit', [LessonPlanController::class, 'edit'])->name('teacher.lessons.edit');
    Route::put('/teacher/lessons/{id}', [LessonPlanController::class, 'update'])->name('teacher.lessons.update');
    Route::delete('/teacher/lessons/{id}', [LessonPlanController::class, 'destroy'])->name('teacher.lessons.delete');
    Route::get('/teacher/survey',[SurveyController::class,'create'])->name('teacher.survey.create');

    Route::post('/teacher/survey/store',[SurveyController::class,'store'])->name('teacher.survey.store');

});


Route::get('/head', [HeadController::class, 'index'])
    ->middleware(['auth', 'role:head']);
Route::get('/head1', [HeadController::class, 'index1'])
    ->middleware(['auth', 'role:head']);

Route::middleware(['auth', 'role:head'])->group(function () {

    Route::get('/head/lessons', [LessonPlanController::class, 'review'])
        ->name('head.lessons');

    Route::post('/head/lessons/{id}/approve', [LessonPlanController::class, 'approve'])
        ->name('head.lessons.approve');

    Route::post('/head/lessons/{id}/reject', [LessonPlanController::class, 'reject'])
        ->name('head.lessons.reject');

    Route::post('/head/lesson/{id}/feedback',[LessonPlanController::class,'feedback'])
        ->name('head.lessons.feedback');
    Route::post('/head/lesson/{id}/rate',[LessonPlanController::class,'rate'])
        ->name('head.lessons.rate');

    Route::get('/head/survey',[SurveyController::class,'create2'])->name('head.survey.create');

    Route::post('/head/survey/store',[SurveyController::class,'store2'])->name('head.survey.store');

});