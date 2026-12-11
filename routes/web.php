<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;

Route::controller(UserController::class)->group(function(){
    Route::get('/','index')->name('index');
    Route::get('/about','about')->name('about');
    Route::get('/contact','contact')->name('contact');
    Route::get('/login','login')->name('login');
    Route::get('/register','register')->name('register');
    Route::get('/jobs','jobs')->name('jobs');
    Route::get('/companies','companies')->name('company');
    Route::post('/post-register','postRegister')->name('post.register');
    Route::post('/post-contact','postContact')->name('post.contact');
});

Route::prefix('admin')->group(function(){
    Route::controller(AdminController::class)->group(function(){
        Route::get('/dashboard','dashboard')->name('dashboard');
        Route::get('/post-jobs','postJobs')->name('post.job');
        Route::get('/candidate','candidate')->name('candidate');
        Route::get('/delete-user/{id}','deleteUser')->name('delete.user');
        Route::match(['GET','POST'],'/update-user/{id}','editUser')->name('edit.user');
    });
});
Route::prefix('candidate')->group(function(){
    Route::view('/dashboard','candidate.candidate-dashboard');
});










