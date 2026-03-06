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

// ============================================
// PAGES PRINCIPALES
// ============================================

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pages statiques
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/missions', [HomeController::class, 'missions'])->name('missions');
Route::get('/history', [HomeController::class, 'history'])->name('history');

// ============================================
// SECTIONS DU SITE
// ============================================

// Bureau
Route::get('/bureau', [BureauController::class, 'index'])->name('bureau.index');
Route::get('/bureau/{member}', [BureauController::class, 'show'])->name('bureau.show');

// Bibliothèque
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');

// Logement
Route::get('/housing', [HousingController::class, 'index'])->name('housing.index');
Route::get('/housing/{housing}', [HousingController::class, 'show'])->name('housing.show');

// Événements
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Actualités
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

// ============================================
// FORMULAIRES
// ============================================

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Inscription étudiants
Route::get('/register', [StudentController::class, 'create'])->name('students.create');
Route::post('/register', [StudentController::class, 'store'])->name('students.store');

// ============================================
// ADMINISTRATION (protégé plus tard)
// ============================================

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Authentification (à décommenter quand vous installerez Breeze)
// require __DIR__.'/auth.php';
// Routes pour le logement
Route::prefix('logement')->name('housing.')->group(function () {
    Route::get('/', [HousingController::class, 'index'])->name('index');
    Route::get('/formulaire', [HousingController::class, 'create'])->name('formulaire');
    Route::post('/soumettre', [HousingController::class, 'store'])->name('store');
    Route::get('/merci/{id}', [HousingController::class, 'merci'])->name('merci');
    Route::get('/modifier/{id}', [HousingController::class, 'edit'])->name('edit');
    Route::put('/modifier/{id}', [HousingController::class, 'update'])->name('update');
});