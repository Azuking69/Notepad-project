<?php

// import
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

// Laravel 초기화면 표시
Route::get('/', function () {
    return view('welcome');
});

// note table의 데이터 취득
Route::get('/notes', [NoteController::class, 'index']);

// create notepad
Route::post('/notes', [NoteController::class, 'store']);
