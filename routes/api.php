<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeveloperController;
use App\Http\Controllers\Api\GithubController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RecommendationController;

// Autenticación pública
Route::post('/login', [AuthController::class, 'login']);

// Autenticación GitHub
Route::get('/auth/github', [GithubController::class, 'redirect']);
Route::get('/auth/github/callback', [GithubController::class, 'callback']);

// Administración: PRIMERO, porque tiene rutas fijas como /stats
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/developers/stats', [DeveloperController::class, 'stats']);
    Route::get('/developers', [DeveloperController::class, 'developers']);
    Route::get('/projects/stats', [ProjectController::class, 'stats']);
    Route::get('/projects-with-users', [ProjectController::class, 'getProjectsWithUsers']);
    Route::get('/projects/{id}/reports', [ProjectController::class, 'reports']);
    Route::post('/projects/{project}/assign-users', [ProjectController::class, 'assignUsers']);
    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus']);
    Route::apiResource('incidents', IncidentController::class);
    Route::apiResource('users', UserController::class);
});

// Autenticados (cualquier rol)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/developers/{id}', [DeveloperController::class, 'show']);
    Route::post('/github/connect', [GithubController::class, 'connect']);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('reports', ReportController::class);

    Route::get('/recommendations', [RecommendationController::class, 'index']);
    Route::post('/recommendations/generate', [RecommendationController::class, 'generate']);
});
