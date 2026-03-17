<?php

// import
use App\Http\Controllers\NotePageController;
use Illuminate\Support\Facades\Route;

// Laravel 초기 화면 표시
Route::get('/', function () {
    return view('welcome');
});

// 메모장 전부 확인 화면 표시
Route::get('/notes', [NotePageController::class, 'index']);

// 새로운 메모장 작성 화면 표시
Route::post('/notes', [NotePageController::class, 'store']);

// 1개 메모장 취득 화면 표시
Route::get('/notes/{id}/edit', [NotePageController::class, 'edit']);

// Update 화면 표시
Route::put('/notes/{id}', [NotePageController::class, 'update']);

// 메모장 삭제 화면 표시
Route::delete('/notes/{id}', [NotePageController::class, 'destroy']);