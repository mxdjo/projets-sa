<?php

use App\Http\Controllers\Admin\AccueilController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\ComptesController;
use App\Http\Controllers\Admin\ConnexionController;
use App\Http\Controllers\Admin\MonCompteController;
use App\Http\Controllers\Admin\ParametreController;
use App\Http\Controllers\Admin\TableauDeBordController;
use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalogueController::class)->name('catalogue');
Route::get('articles/{article}', [CatalogueController::class, 'show'])->name('article');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('connexion', [ConnexionController::class, 'create'])->name('connexion');
        Route::post('connexion', [ConnexionController::class, 'store']);
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', AccueilController::class)->name('accueil');
        Route::post('deconnexion', [ConnexionController::class, 'destroy'])->name('deconnexion');

        // Articles : administrateur et contributeurs (chacun ses articles)
        Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('articles/{article}/modifier', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

        Route::get('mon-compte', [MonCompteController::class, 'edit'])->name('mon-compte');
        Route::put('mon-compte', [MonCompteController::class, 'update']);

        // Réservé à l'administrateur
        Route::middleware('can:administrer')->group(function () {
            Route::get('tableau-de-bord', TableauDeBordController::class)->name('tableau-de-bord');
            Route::put('parametres', [ParametreController::class, 'update'])->name('parametres.update');
            Route::post('comptes', [ComptesController::class, 'store'])->name('comptes.store');
            Route::put('comptes/{compte}', [ComptesController::class, 'update'])->name('comptes.update');
            Route::delete('comptes/{compte}', [ComptesController::class, 'destroy'])->name('comptes.destroy');
            Route::post('categories', [CategoriesController::class, 'store'])->name('categories.store');
            Route::put('categories/{categorie}', [CategoriesController::class, 'update'])->name('categories.update');
            Route::delete('categories/{categorie}', [CategoriesController::class, 'destroy'])->name('categories.destroy');
        });
    });
});
