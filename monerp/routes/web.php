<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hello/{name}', function ($name) {
    return "Hello " . $name;
});



Route::get('/start/{name}/{age}', [TestController::class, 'afficher'])
    ->where(['name' => '[A-Za-z]+', 'age' => '[0-9]+']);

Route::get('/start/{name}/{age}/{tel?}', [TestController::class, 'start'])
    ->where(['name' => '[A-Za-z]+', 'age' => '[0-9]+']);



Route::get('/respSimple', function () {
    return response('Hello world', 404)
        ->header('Content-Type', 'text/plain');
});

Route::get('/respJson', function () {
    return response()->json([
        'name' => 'Kamel',
        'pays' => 'Tunisie'
    ]);
});


Route::get('/layout', function () {
    return view('layout');
});



Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/clients/create', [ClientController::class, "create"])->name("clients.create");


Route::post("/clients", [ClientController::class, "save"])->name("clients.save");

Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');




// Formulaire d'édition
Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');

// Traitement de la modification
Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');

// Suppression 
Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');


Route::resource('categories', CategorieController::class)
     ->parameters(['categories' => 'categorie']);


Route::resource('produits', ProduitController::class);

Route::fallback(function () {
    return "Désolé, page introuvable";
});
