<?php

use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::controller(ProduitController::class)-> group(function(){

    Route::get('/produits', 'index');
    Route::get('/produits/create', 'create');
    Route::get('/produits/{id}', 'show');
    Route::get('/produits/{id}/edit', 'edit');
    Route::post('/produits', 'store');
    Route::patch('/produits/{id}', 'update');
    Route::delete('/produits/{id}', 'destroy');

});