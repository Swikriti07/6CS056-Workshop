
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return redirect()->route('login');
});



Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');


    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});



Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // Course search using Fetch API
    Route::get(
        '/courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Course CRUD
    Route::resource('courses', CourseController::class);



    // Student data using Fetch API
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    // Student CRUD
    Route::resource('students', StudentController::class);

});
