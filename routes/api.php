
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeveloperController;
use App\Http\Controllers\Api\GithubController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;

// Autenticación pública
Route::post('/login', [AuthController::class, 'login']);

// Autenticación con Sanctum
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('reports', ReportController::class);

    Route::get('/developers/{id}', [DeveloperController::class, 'show']);

    Route::post('/github/connect', [GithubController::class, 'connect']);

});

// Administración
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus']);
    Route::apiResource('users', UserController::class);

    Route::get('/developers/stats', [DeveloperController::class, 'stats']);
    Route::get('/developers', [DeveloperController::class, 'developers']);

    Route::get('/projects/stats', [ProjectController::class, 'stats']);
    Route::get('/projects-with-users', [ProjectController::class, 'getProjectsWithUsers']);
    Route::post('/projects/{project}/assign-users', [ProjectController::class, 'assignUsers']);
    Route::get('/projects/{id}/reports', [ProjectController::class, 'reports']);

    Route::apiResource('incidents', IncidentController::class);

});

// Autenticación GitHub
Route::get('/auth/github', [GithubController::class, 'redirect']);
Route::get('/auth/github/callback', [GithubController::class, 'callback']);
