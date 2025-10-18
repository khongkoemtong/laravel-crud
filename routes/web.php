<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; 




    Route::get('/',[UserController::class,'login'])->name('login');
     Route::get('/register',[UserController::class ,'registerpage'])->name('registerpage');
     Route::post('/register',[UserController::class,'register_logic'])->name('register_logic');
     Route::post('/',[UserController::class,'login_logic'])->name('login_logic');

    

  


    
     Route::get('/teacherpage',[UserController::class,'teacher'])
     ->middleware(['auth','role:Admin,Teacher'])
     ->name('teacher');
     Route::get('/studentpage',[UserController::class,'student'])
     ->middleware(['auth','role:Admin,Teacher,Student'])
     ->name('student');




    //   Admin route 
    Route::middleware(['auth','role:Admin'])->group (function(){
        Route::get('/dashboard',[UserController::class,'dashboard'])->name('dashboard');
        Route::get('/courseform',[UserController::class,'cform'])->name('courseform');
        Route::get('/reportform',[UserController::class,'rform'])->name('reportform');
        Route::get('/studentform',[UserController::class,'studentform'])->name('studentform');
        Route::get('/teacherform',[UserController::class,'teacherform'])->name('teacherform');

        //  form logic
        Route::post('/studentform',[UserController::class,'studentform_logic'])->name('studentform');
        Route::post('/teacherform',[UserController::class,'teacherform_logic'])->name('teacherform');
        Route::post ('/courseform',[UserController::class,'courseform_logic'])->name('courseform_logic');
        Route::post('/reportform',[UserController::class,'reportform_logic'])->name('reportform_logic');


        // table pagee 
        Route::get('/studentlist',[UserController::class,'studentlist'])->name('studentlist');
         


    });

