<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\User;
use App\Http\Controllers\UploadController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('users', [UserController::class, 'users']);
Route::get('insert-user', [UserController::class, 'insertUser']);
Route::get('update-user', [UserController::class, 'updateUser']);
Route::get('delete-user', [UserController::class, 'deleteUser']);

Route::get('students', [StudentController::class, 'getStudents']);
Route::get('insert-student', [StudentController::class, 'insertStudent']);
Route::get('update-student', [StudentController::class, 'updateStudent']);
Route::get('delete-student', [StudentController::class, 'deleteStudent']);

Route::get('user', [UserController::class, 'getUser']);

Route::get('queries', [UserController::class, 'queries']);

 Route::view('form', 'student');
// Route::post('student', [StudentController::class, 'addStudent']);
// Route::put('student', [StudentController::class, 'updateStud']);
// Route::delete('student', [StudentController::class, 'deleteStud']);

// Route::any('student', [StudentController::class, 'any']); // any method is allowed
Route::match(['get', 'post'], 'student', [StudentController::class, 'any']); // we can specify methods

Route::view('user-form', 'user-data');
Route::post('user-data', [UserController::class, 'userLogin']);

Route::get('login', [User::class, 'login']);
Route::post('login', [User::class, 'loginUser']);
Route::view('profile', 'profile');
Route::get('logout', [User::class, 'logout']);

Route::view('add-user', 'add-user');
Route::post('add-user', [User::class, 'addUser']);

Route::view('upload', 'upload');
Route::post('upload', [UploadController::class, 'upload']);

Route::view('home', 'home');
Route::view('about', 'about');
// Route::get('about/{lang?}', function($lang = null) {
// 	if ($lang) {
// 		app()->setLocale($lang);
// 	}
// 	return view('about');
// });

Route::get('setLocale/{lang}', function($lang) {
	if (in_array($lang, ['en', 'ru', 'hi'])) {
		session(['locale' => $lang]);
	}
	return redirect()->back();
});

Route::middleware('setLang')->group(function() {
	Route::view('home', 'home');
	Route::view('about', 'about');
});


