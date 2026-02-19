<?php

use App\Http\Controllers\RickAndMortyController;
use Illuminate\Support\Facades\Route;

Route::get('/rick-and-morties', [RickAndMortyController::class, 'apiIndex']);
Route::post('/rick-and-morties', [RickAndMortyController::class, 'apiStore']);
Route::post('/rick-and-morty/sync', [RickAndMortyController::class, 'apiSyncFromPublicApi']);
Route::get('/rick-and-morty/{rickAndMorty}', [RickAndMortyController::class, 'apiShow']);
Route::put('/rick-and-morty/{rickAndMorty}', [RickAndMortyController::class, 'apiUpdate']);
Route::patch('/rick-and-morty/{rickAndMorty}', [RickAndMortyController::class, 'apiUpdate']);
Route::delete('/rick-and-morty/{rickAndMorty}', [RickAndMortyController::class, 'apiDestroy']);