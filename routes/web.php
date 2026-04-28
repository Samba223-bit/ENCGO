<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('login');
});
// Route::get('fonctionnaire', [FonctionnaireController::class, 'index'])->middleware('role:fonctionnaire');
// Route::get('/responsable', [ResponsableController::class, 'index'])->middleware('role:responsable,fonctionnaire');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Mot de passe oublié
    Route::get('/forgot-password', [\App\Http\Controllers\PasswordResetRequestController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetRequestController::class, 'store'])->name('password.email');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');

    // Demandes (commun à tous les rôles)
    Route::get('/demandes/creation', [DemandeController::class, 'create'])->name('demandes.create');
    Route::post('/demandes/creation', [DemandeController::class, 'store'])->name('demandes.store');
    Route::get('/mes-demandes', [DemandeController::class, 'mesDemandes'])->name('demandes.mesdemandes');
    Route::get('/demandes/{id}/pdf', [DemandeController::class, 'downloadPDF'])->name('demandes.pdf');
    Route::get('/demandes/{id}/edit', [DemandeController::class, 'edit'])->name('demandes.edit');
    Route::put('/demandes/{id}', [DemandeController::class, 'update'])->name('demandes.update');
    Route::delete('/demandes/{id}', [DemandeController::class, 'destroy'])->name('demandes.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/api/notifications/unread', [NotificationController::class, 'getUnreadJson']);
    Route::post('/api/notifications/mark-read', [NotificationController::class, 'markAllAsRead']);

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register']);
        
        // Gestion des utilisateurs (Admin)
        Route::resource('utilisateurs', \App\Http\Controllers\UtilisateurController::class);

        // Demandes de réinitialisation de mot de passe
        Route::get('/admin/password-requests', [\App\Http\Controllers\PasswordResetRequestController::class, 'index'])->name('admin.password.requests');
        Route::post('/admin/password-requests/{id}/reset', [\App\Http\Controllers\PasswordResetRequestController::class, 'reset'])->name('admin.password.reset');
        Route::delete('/admin/password-requests/{id}', [\App\Http\Controllers\PasswordResetRequestController::class, 'destroy'])->name('admin.password.destroy');
    });

    // Fonctionnaire
    Route::middleware('role:fonctionnaire')->group(function () {
        Route::get('/fonctionnaire', [DashboardController::class, 'fonctionnaireDashboard'])->name('fonctionnaire.dashboard');
    });

    // Responsable & Admin
    Route::middleware('role:responsable,admin')->group(function () {
        Route::get('/responsable', [DashboardController::class, 'responsableDashboard'])->name('responsable.dashboard');
        
        // Catégories & Services
        Route::resource('categories', \App\Http\Controllers\CategorieController::class)->parameters(['categories' => 'categorie'])->except(['create', 'show', 'edit']);
        Route::resource('services', \App\Http\Controllers\ServiceController::class)->except(['create', 'show', 'edit']);

        // Articles & Demandes
        Route::resource('articles', ArticleController::class);
        Route::get('/demandes', [DemandeController::class, 'index'])->name('demandes.index');
        Route::post('/demandes/{demande}/traiter', [DemandeController::class, 'traiter'])->name('demandes.traiter');

        // Création de demande pour Responsable/Admin (reste dans leur interface)
        Route::get('/demandes/create-responsable', [DemandeController::class, 'createForResponsable'])->name('demandes.create.responsable');
        Route::post('/demandes/create-responsable', [DemandeController::class, 'store'])->name('demandes.store.responsable');
    });
});