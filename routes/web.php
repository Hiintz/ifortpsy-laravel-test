<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscriptionController;

// Redirection de la page d'accueil vers la liste des inscriptions
Route::get('/', function () {
    return redirect()->route('inscriptions.index');
});

// Routes pour la gestion des inscriptions
Route::resource('inscriptions', InscriptionController::class);

// Route spéciale pour basculer la priorité
Route::patch('inscriptions/{inscription}/priority', [InscriptionController::class, 'togglePriority'])
     ->name('inscriptions.togglePriority');
