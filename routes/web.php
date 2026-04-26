<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BureauController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HousingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;

// ============================================
// PAGES PRINCIPALES
// ============================================

// Page d'accueil
Route::get('/', [PageController::class, 'home'])->name('home');

// Pages statiques
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/missions', [PageController::class, 'missions'])->name('missions');
Route::get('/history', [PageController::class, 'history'])->name('history');

// Contact
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'storeContact'])->name('contact.store');

// ============================================
// SECTIONS DU SITE
// ============================================

// Bureau
Route::get('/bureau', [BureauController::class, 'index'])->name('bureau.index');
Route::get('/bureau/{member}', [BureauController::class, 'show'])->name('bureau.show');

// Bibliothèque
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index')->middleware('auth');
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show')->middleware('auth');
Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download')->middleware('auth');
Route::get('/my-downloads', [DocumentController::class, 'downloadHistory'])->name('documents.history')->middleware('auth');

// Logement
Route::get('/housing', [HousingController::class, 'index'])->name('housing.index')->middleware('auth');
Route::get('/housing/{housing}', [HousingController::class, 'show'])->name('housing.show')->middleware('auth');

// Événements
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Actualités
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

// ============================================
// FORMULAIRES
// ============================================

// Authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Profil étudiant (utilisateur connecté)
Route::get('/profile', [StudentController::class, 'profile'])->name('students.profile')->middleware('auth');

// Inscription étudiants (simple redirection)
Route::get('/register', function () {
    return redirect()->route('login', ['register' => 1]);
})->name('students.create');

// ============================================
// ADMINISTRATION (protégé plus tard)
// ============================================

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des documents (Admin only)
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    
    // Gestion des étudiants (Admin only)
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    
    // Gestion des demandes de logement (Admin only)
    Route::get('/housing-requests', [StudentController::class, 'housingRequests'])->name('housing.requests');
    Route::put('/housing-requests/{demande}/status', [StudentController::class, 'updateHousingStatus'])->name('housing.updateStatus');
    Route::get('/housing-requests/export', [StudentController::class, 'exportHousingRequests'])->name('housing.export');

    // Gestion du bureau
    Route::prefix('bureau')->name('bureau.')->group(function () {
        Route::get('/', [BureauController::class, 'adminIndex'])->name('index');
        Route::get('/create', [BureauController::class, 'create'])->name('create');
        Route::post('/', [BureauController::class, 'store'])->name('store');
        Route::get('/{member}/edit', [BureauController::class, 'edit'])->name('edit');
        Route::put('/{member}', [BureauController::class, 'update'])->name('update');
        Route::delete('/{member}', [BureauController::class, 'destroy'])->name('destroy');
    });
});

// Authentification (à décommenter quand vous installerez Breeze)
// require __DIR__.'/auth.php';
// Routes pour le logement
Route::prefix('logement')->name('housing.')->group(function () {
    Route::get('/', [HousingController::class, 'index'])->name('index');
    Route::get('/formulaire', [HousingController::class, 'create'])->name('formulaire');
    Route::post('/soumettre', [HousingController::class, 'store'])->name('store');
    Route::get('/merci/{id}', [HousingController::class, 'merci'])->name('merci');
    Route::get('/modifier/{id}', [HousingController::class, 'edit'])->name('edit')->middleware('auth');
    Route::put('/modifier/{id}', [HousingController::class, 'update'])->name('update')->middleware('auth');
});