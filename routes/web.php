<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\TimeTableController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\TimeTableController as TeacherTimeTableController;
use App\Http\Controllers\Teacher\BlogController as TeacherBlogController;
use App\Http\Controllers\Teacher\NoticeController as TeacherNoticeController;
use App\Http\Controllers\Teacher\CommentController as TeacherCommentController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\TimeTableController as StudentTimeTableController;
use App\Http\Controllers\Student\BlogController as StudentBlogController;
use App\Http\Controllers\Student\NoticeController as StudentNoticeController;
use App\Http\Controllers\Student\CommentController as StudentCommentController;

/*

|--------------------------------------------------------------------------

| Admin Routes

|--------------------------------------------------------------------------

*/

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {

        return view('admin.dashboard');
    })->name('dashboard');


    Route::resource('departments', DepartmentController::class);
    Route::resource('academic_years', AcademicYearController::class);
    Route::resource('timetables', TimeTableController::class);
    Route::resource('notices', NoticeController::class);
    Route::resource('assignments', AssignmentController::class);
    Route::resource('blogs', BlogController::class);
    Route::resource('users', AdminUserController::class);

    Route::post('/comments/{blog}', [CommentController::class, 'store'])

        ->name('comments.store');


    Route::put('/comments/{comment}', [CommentController::class, 'update'])

        ->name('comments.update');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])

        ->name('comments.destroy');
});

/*

|--------------------------------------------------------------------------

| Teacher Routes

|--------------------------------------------------------------------------

*/

Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {

    Route::get('/dashboard', function () {

        return view('teacher.dashboard');
    })->name('dashboard');

    Route::resource('assignments', TeacherAssignmentController::class);
    Route::resource('timetables', TeacherTimeTableController::class);
    Route::resource('blogs', TeacherBlogController::class);
    Route::resource('notices', TeacherNoticeController::class);

    Route::post('/comments/{blog}', [TeacherCommentController::class, 'store'])
        ->name('comments.store');

    Route::put('/comments/{comment}', [TeacherCommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}', [TeacherCommentController::class, 'destroy'])
        ->name('comments.destroy');
});


/*

|--------------------------------------------------------------------------

|  (Student) 

|--------------------------------------------------------------------------

*/

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {

    Route::get('/dashboard', function () {

        return view('student.dashboard');
    })->name('dashboard');

    Route::resource('assignments', StudentAssignmentController::class);
    Route::resource('timetables', StudentTimeTableController::class);
    Route::resource('blogs', StudentBlogController::class);
    Route::resource('notices', StudentNoticeController::class);
    Route::post('/comments/{blog}', [StudentCommentController::class, 'store'])
        ->name('comments.store');


    Route::put('/comments/{comment}', [StudentCommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}', [StudentCommentController::class, 'destroy'])
        ->name('comments.destroy');
});


Route::get('/', function () {

    if (Auth::check()) {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($user->role === 'teacher') {
            return redirect('/teacher/dashboard');
        }

        if ($user->role === 'student') {
            return redirect('/student/dashboard');
        }

        Auth::logout();
        return redirect('/login')->with('error', 'Invalid user role.');
    }

    return redirect('/login');
});
