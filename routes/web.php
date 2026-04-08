<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\DashboardController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('produits', ProduitController::class);
    Route::resource('commandes', CommandeController::class);
    // Dans le groupe middleware('auth')
    Route::get('/commandes/{commande}/telecharger-facture', [CommandeController::class, 'downloadPDF'])
    ->name('commandes.download_pdf');
    
    Route::middleware('can:access-gestionnaire')->group(function () {
        Route::get('/gestion/commandes', [CommandeController::class, 'indexGestionnaire'])->name('commandes.gestion');
        Route::patch('/commandes/{commande}/status', [CommandeController::class, 'updateStatus'])->name('commandes.updateStatus');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('produits', ProduitController::class)->except(['index', 'show']);
        Route::get('/notifications/{id}/read', function($id) {
            $notification = auth()->user()->notifications()->findOrFail($id);
            $notification->markAsRead();

            // On redirige vers la page de gestion des commandes
            return redirect()->route('commandes.gestion')->with('success', 'Commande prête à être gérée.');
        })->name('notifications.read_and_redirect');
        Route::patch('/produits/{produit}/archive', [ProduitController::class, 'archive'])->name('produits.archive');
    });
});

require __DIR__.'/auth.php';


