<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
// Route::get('/', [TaskController::class, 'index'])->name('task.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Groupe de routes PROTÉGÉES par authentification
// Toutes les routes à l'intérieur nécessitent que l'utilisateur soit connecté
Route::middleware('auth')->group(function () {
 // Route RACINE : Affiche la liste des tâches (page d'accueil)
    // GET / → Controller: TaskController, Méthode: index
    // Nom de route: index.formulaire (utilisé dans les redirections)
Route::get('/', [TaskController::class, 'index'])->name('index.formulaire');
// Route pour STOCKER une nouvelle tâche (traitement du formulaire)
    // POST /store → Controller: TaskController, Méthode: store
Route::post('/store', [TaskController::class, 'store'])->name('tasks.store');
// Route pour METTRE À JOUR une tâche existante
    // PUT /tasks/{task} → Controller: TaskController, Méthode: update
    // {task} est un paramètre de route qui injecte automatiquement le modèle Task
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
 // Route pour SUPPRIMER une tâche
    // DELETE /tasks/{task} → Controller: TaskController, Méthode: destroy
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});


require __DIR__.'/auth.php';
