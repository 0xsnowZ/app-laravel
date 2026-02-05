<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ClientController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', function () {
    return redirect()->route('commandes.index');
});

/*
|--------------------------------------------------------------------------
| Routes pour les Commandes
|--------------------------------------------------------------------------
*/
Route::prefix('commandes')->name('commandes.')->group(function () {
    // CRUD de base
    Route::get('/', [CommandeController::class, 'index'])->name('index');
    Route::get('/create', [CommandeController::class, 'create'])->name('create');
    Route::post('/', [CommandeController::class, 'store'])->name('store');
    Route::get('/search', [CommandeController::class, 'search'])->name('search');
    Route::get('/export-excel', [CommandeController::class, 'exportExcel'])->name('export-excel');
    
    Route::get('/{id}', [CommandeController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [CommandeController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CommandeController::class, 'update'])->name('update');
    Route::delete('/{id}', [CommandeController::class, 'destroy'])->name('destroy');
    
    // Gestion des produits dans la commande (Many-to-Many)
    Route::post('/{id}/produits', [CommandeController::class, 'addProduit'])->name('add-produit');
    Route::put('/{id}/produits/{produitId}', [CommandeController::class, 'updateProduit'])->name('update-produit');
    Route::delete('/{id}/produits/{produitId}', [CommandeController::class, 'removeProduit'])->name('remove-produit');
    Route::post('/{id}/sync-produits', [CommandeController::class, 'syncProduits'])->name('sync-produits');
    
    // Calculs et totaux
    Route::get('/{id}/total', [CommandeController::class, 'calculateTotal'])->name('total');
    Route::post('/{id}/recalculate', [CommandeController::class, 'recalculate'])->name('recalculate');
    
    // Changements de statut
    Route::post('/{id}/validate', [CommandeController::class, 'validate'])->name('validate');
    Route::post('/{id}/cancel', [CommandeController::class, 'cancel'])->name('cancel');
    Route::post('/{id}/deliver', [CommandeController::class, 'deliver'])->name('deliver');
    Route::post('/{id}/close', [CommandeController::class, 'close'])->name('close');
    
    // Export et impression
    Route::get('/{id}/export-pdf', [CommandeController::class, 'exportPdf'])->name('export-pdf');
    Route::get('/{id}/print', [CommandeController::class, 'print'])->name('print');
    
    // Notifications et historique
    Route::post('/{id}/notify', [CommandeController::class, 'notifyClient'])->name('notify');
    Route::get('/{id}/history', [CommandeController::class, 'history'])->name('history');
    
    // Archivage
    Route::post('/{id}/archive', [CommandeController::class, 'archive'])->name('archive');
    Route::post('/{id}/restore', [CommandeController::class, 'restore'])->name('restore');
});

/*
|--------------------------------------------------------------------------
| Routes pour les Produits
|--------------------------------------------------------------------------
*/
Route::resource('produits', ProduitController::class);

/*
|--------------------------------------------------------------------------
| Routes pour les Clients
|--------------------------------------------------------------------------
*/
Route::resource('clients', ClientController::class);
