<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodolistApiController;
use App\Http\Controllers\Api\AuthApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ici sont définies toutes les routes pour l'API REST
|
*/

// Routes d'authentification (SANS authentification)
Route::post('/auth/login', [AuthApiController::class, 'login'])->name('api.auth.login');

// Routes protégées (AVEC authentification Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // Routes d'authentification (AVEC authentification)
    Route::post('/auth/logout', [AuthApiController::class, 'logout'])->name('api.auth.logout');
    Route::post('/auth/refresh-token', [AuthApiController::class, 'refreshToken'])->name('api.auth.refresh-token');
    Route::get('/auth/me', [AuthApiController::class, 'me'])->name('api.auth.me');
    
    // Récupérer les statistiques (AVANT les routes paramétrées!)
    Route::get('/todolist/stats', [TodolistApiController::class, 'stats'])->name('api.todolist.stats');
    
    // Récupérer tous les tâches
    Route::get('/todolist', [TodolistApiController::class, 'index'])->name('api.todolist.index');
    
    // Créer une nouvelle tâche
    Route::post('/todolist', [TodolistApiController::class, 'store'])->name('api.todolist.store');
    
    // Récupérer une tâche spécifique
    Route::get('/todolist/{todolist}', [TodolistApiController::class, 'show'])->name('api.todolist.show');
    
    // Mettre à jour une tâche
    Route::put('/todolist/{todolist}', [TodolistApiController::class, 'update'])->name('api.todolist.update');
    
    // Supprimer une tâche
    Route::delete('/todolist/{todolist}', [TodolistApiController::class, 'destroy'])->name('api.todolist.destroy');
    
    // Basculer le statut complété/non-complété
    Route::patch('/todolist/{todolist}/toggle', [TodolistApiController::class, 'toggle'])->name('api.todolist.toggle');
});
