<?php
use App\Http\Controllers\MotController;
use Illuminate\Support\Facades\Route;

Route::redirect('/','/mots' );  // l'accueil mène à la liste
Route::get('/mots/du-jour', [MotController::class, 'duJour'])->name('mots.dujour'); // bonus : AVANT la ressource

Route::resource('mots', MotController::class); // les 7 routes du CRUD

