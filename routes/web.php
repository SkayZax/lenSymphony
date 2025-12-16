<?php

use App\Http\Controllers\Auth\AuthController;
use App\Models\Arrangement;
use App\Models\Partition;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    $partitions = Partition::orderByDesc('popularity')->take(6)->get();

    $arrangements = Arrangement::with('partition')->orderByDesc('popularity')->take(4)->get();

    return view('accueil', compact('partitions', 'arrangements'));
});

Route::get('/a_propos',function(){
    return view ('a_propos');
});

Route::get('/contact',function(){
    return view ('contact');
});

Route::get('/partitions',function(){
    $partitions = Partition::withCount('arrangements')
        ->latest()
        ->paginate(12);

    return view ('partitions', compact('partitions'));
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/password/change', [ProfileController::class, 'showChangePasswordForm'])
        ->name('password.change');

    Route::post('/password/change', [ProfileController::class, 'changePassword'])
        ->name('password.change.update');

    Route::get('/profile/delete', [ProfileController::class, 'confirmDelete'])
        ->name('profile.delete.confirm');

    Route::delete('/profile/delete', [ProfileController::class, 'delete'])
        ->name('profile.delete');

});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Gestion des utilisateurs
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Partitions
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');

    // Arrangements
    Route::post('/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');
    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])->name('arrangements.update');
    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])->name('arrangements.destroy');
});


Route::middleware(['auth', 'role:arrangeur'])->prefix('arrangeur')->name('arrangeur.')->group(function () {

    // Tableau de bord arrangeur
    Route::get('/dashboard', [ArrangeurController::class, 'index'])->name('dashboard');

    // Partitions (propriétaire uniquement)
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])
        ->middleware('can:update,partition')
        ->name('partitions.update');

    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])
        ->middleware('can:delete,partition')
        ->name('partitions.destroy');

    // Arrangements
    Route::post('/arrangements', [ArrangementController::class, 'store'])->name('arrangements.store');

    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])
        ->middleware('can:update,arrangement')
        ->name('arrangements.update');

    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])
        ->middleware('can:delete,arrangement')
        ->name('arrangements.destroy');
});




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

Route::get('/partitions/create', function () {
    return view('partitions.create');
});
Route::get('/partitions/show', function () {
    return view('partitions.show');
});

Route::get('/partitions/update', function () {
    $fakePartition = new Partition([
        'title' => 'Symphonie No. 9 (Ode à la Joie)',
        'composer' => 'Ludwig van Beethoven',
        'genre' => 'Classique',
        'description' => "Ceci est une description de test.",
        // Note: l'ID et les dates ne sont pas remplis par fill(), on les force si besoin
    ]);

    // On force l'ID manuellement pour le formulaire (action="/partitions/1")
    $fakePartition->id = 1;
    $fakePartition->image = null;
    $fakePartition->file_path = 'partitions/fake.musicxml';
    return view('partitions.update', ['partition' => $fakePartition]);
});
