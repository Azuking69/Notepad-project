<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

// 메모장 전부 확인
Route::get('/notes', [NoteController::class, 'index']);

// 새로운 메모장 작성
Route::post('/notes', [NoteController::class, 'store']);

// 1개 메모장 취득
Route::get('/notes/{id}', [NoteController::class, 'show']);

// Update
Route::put('notes/{id}', [NoteController::class, 'update']);

// 메모장 삭제
Route::delete('notes/{id}', [NoteController::class, 'destroy']);