<?php

use App\Models\Arrangement;
use App\Models\Partition;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PartitionController;

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/

// Contrôleurs principaux (Assurez-vous que ces fichiers existent bien dans ces namespaces)
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ArrangementController;
use App\Http\Controllers\Admin\AdminController;         // À vérifier selon votre structure de dossiers
use App\Http\Controllers\Admin\AdminUserController;     // À vérifier selon votre structure de dossiers
use App\Http\Controllers\Arrangeur\ArrangeurController; // À vérifier selon votre structure de dossiers

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $partitions = Partition::orderByDesc('popularity')->take(6)->get();
    $arrangements = Arrangement::with('partition', 'user')->orderByDesc('popularity')->take(4)->get();

    return view('accueil', compact('partitions', 'arrangements'));
});

Route::view('/a_propos', 'a_propos');
Route::view('/contact', 'contact');

/*
|--------------------------------------------------------------------------
| Partitionss
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,arranger'])->group(function () {
    Route::get('/partitions/{partition}', [PartitionController::class, 'show'])
        ->name('partitions.show');
});

Route::get('/partitions', [PartitionController::class, 'index'])
    ->name('partitions.index');


/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Utilisateur connecté
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/password/change', [ProfileController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/password/change', [ProfileController::class, 'changePassword'])->name('password.change.update');

    Route::get('/profile/delete', [ProfileController::class, 'confirmDelete'])->name('profile.delete.confirm');
    Route::delete('/profile/delete', [ProfileController::class, 'delete'])->name('profile.delete');
});
