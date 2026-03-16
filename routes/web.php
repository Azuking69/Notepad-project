<?php

// import
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

// Laravel 초기화면 표시
Route::get('/', function () {
    return view('welcome');
});
