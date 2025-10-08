<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SectionController;
use App\Http\Controllers\API\QuestionController;

Route::get('/sections', [SectionController::class, 'index']);
Route::get('/sections/{id}', [SectionController::class, 'show']);
Route::post('/questions/{id}/check-answer', [QuestionController::class, 'checkAnswer']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
