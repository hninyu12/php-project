<?php

use App\Http\Controllers\Api\AssignmentApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BlogApiController;
use App\Http\Controllers\Api\CommentApiController;
use App\Http\Controllers\Api\DepartmentApiController;
use App\Http\Controllers\Api\NoticeApiController;
use App\Http\Controllers\Api\TimeTableApiController;
use App\Http\Controllers\Api\UserApiController;
use Faker\Provider\UserAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register',[AuthApiController::class,'register']);
Route::post('/login',[AuthApiController::class,'login']);
Route::post('/logout',[AuthApiController::class,'logout'])->middleware('auth:sanctum');

Route::get('users',[UserApiController::class,'users']);
Route::post('users',[UserApiController::class,'userCreate']);
Route::get('users/{id}',[UserApiController::class,'userDetail']);
Route::put('users/{id}/update',[UserApiController::class,'userUpdate']);


Route::get('departments',[DepartmentApiController::class,'departments'])->middleware('auth:sanctum');
Route::post('departments',[DepartmentApiController::class,'departmentCreate']);
Route::get('departments/{id}',[DepartmentApiController::class,'departmentDetail']);
Route::put('departments/{id}/update',[DepartmentApiController::class,'departmentUpdate']);
Route::patch('departments/{id}/update',[DepartmentApiController::class,'departmentUpdate']);

Route::middleware('auth:sanctum')->group(function(){
Route::get('timetables',[TimeTableApiController::class,'timetables']);
});

Route::get('notices',[NoticeApiController::class,'notices']);
Route::post('notices',[NoticeApiController::class,'noticeCreate']);
Route::get('notices/{id}',[NoticeApiController::class,'noticeDetail']);
Route::post('notices/{id}/update',[NoticeApiController::class,'noticeUpdate']);

Route::get('timetables',[TimeTableApiController::class,'timetables']);
Route::post('timetables',[TimeTableApiController::class,'timetableCreate']);
Route::get('timetables/{id}',[TimeTableApiController::class,'timetableDetail']);
Route::put('timetables/{id}/update',[TimeTableApiController::class,'timetableUpdate']);

Route::get('blogs',[BlogApiController::class,'blogs']);
Route::post('blogs',[BlogApiController::class,'blogCreate']);
Route::get('blogs/{id}',[BlogApiController::class,'blogDetail']);
Route::put('blogs/{id}/update',[BlogApiController::class,'blogUpdate']);

Route::get('assignments',[AssignmentApiController::class,'assignments']);
Route::post('assignments',[AssignmentApiController::class,'assignmentCreate']);
Route::get('assignments/{id}',[AssignmentApiController::class,'assignmentDetail']);
Route::put('assignments/{id}/update',[AssignmentApiController::class,'assignmentUpdate']);

Route::get('comments',[CommentApiController::class,'comments']);
Route::post('comments',[CommentApiController::class,'commentCreate']);
Route::get('comments/{id}',[CommentApiController::class,'commentDetail']);
Route::put('comments/{id}/update',[CommentApiController::class,'commentUpdate']);


