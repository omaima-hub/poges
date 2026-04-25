<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return "Laravel خدام 👍";
});

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect('/home');
    })->name('dashboard');

    Route::get('/home', function () {
        return view('home');
    });

    Route::get('/achats', [FournisseurController::class, 'index']);
    Route::post('/fournisseurs/store', [FournisseurController::class, 'store']);
    Route::get('/ajouter-fournisseur', function () {
        return view('ajouter-fournisseur');
    });
    Route::get('/fournisseur/edit/{id}', [FournisseurController::class, 'edit']);
    Route::post('/fournisseur/update/{id}', [FournisseurController::class, 'update']);
    Route::get('/fournisseur/delete/{id}', [FournisseurController::class, 'delete']);

    Route::get('/commandes', [CommandeController::class, 'index']);
    Route::get('/ajouter-commande', function () {
        return view('ajouter-commande');
    });
    Route::post('/commandes/store', [CommandeController::class, 'store']);
    Route::get('/modifier-commande/{id}', [CommandeController::class, 'edit']);
    Route::post('/modifier-commande/{id}', [CommandeController::class, 'update']);
    Route::get('/supprimer-commande/{id}', [CommandeController::class, 'destroy']);
    Route::get('/details-commande/{id}', [CommandeController::class, 'details']);

    Route::get('/ventes', [VenteController::class, 'index']);
    Route::get('/ajouter-vente', function () {
        return view('ajouter-vente');
    });
    Route::post('/ventes/store', [VenteController::class, 'store']);
    Route::get('/vente/edit/{id}', [VenteController::class, 'edit']);
    Route::post('/vente/update/{id}', [VenteController::class, 'update']);
    Route::get('/vente/delete/{id}', [VenteController::class, 'delete']);
    Route::get('/vente/details/{id}', [VenteController::class, 'details']);
    Route::get('/vente/facture/{id}', [VenteController::class, 'facture']);
    Route::get('/vente/facture-pdf/{id}', [VenteController::class, 'facturePdf']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';