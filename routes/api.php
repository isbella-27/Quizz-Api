<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Api\PhaseController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\ThemeController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::get("/login", [AuthController::class, "tokenLogin"])->name("login");
Route::post('/auth/login', [AuthController::class, 'login']);
Route::put('/phases/{id}', [PhaseController::class, 'update']); 
Route::apiResource('phases', PhaseController::class);
Route::apiResource('themes', ThemeController::class);
Route::apiResource('questions', QuestionController::class);

Route::middleware('auth:sanctum')->group(function () {
    // Route de déconnexion
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Routes pour les phases

    // Routes pour les thèmes

    // Routes pour les questions

});