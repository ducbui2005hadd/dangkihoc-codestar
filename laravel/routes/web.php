<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('courses', CourseController::class);

Route::resource('classes', CourseClassController::class)
    ->parameters(['classes' => 'course_class']);

Route::resource('students', StudentController::class);

Route::resource('registrations', RegistrationController::class);