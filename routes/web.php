<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;

// Redirection vers login par défaut
Route::get('/', function() {
    return redirect()->route('login');
});

// -------------------- Auth -------------------- //
// Affichage formulaire login
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
// Traitement login
Route::post('login', [AuthController::class, 'login']);
// Affichage formulaire register
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
// Traitement register
Route::post('register', [AuthController::class, 'register']);
// Logout
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ---------------- Protected routes (auth) ---------------- //
Route::middleware('auth')->group(function() {
    
    // Dashboard
    Route::get('dashboard', function() {
        return view('dashboard');
    })->name('dashboard');

    // Resources
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('reports', ReportController::class)->only(['index', 'show']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Export sale invoice
    Route::get('sales/{sale}/invoice', [ReportController::class, 'saleInvoice'])->name('sales.invoice');
});
