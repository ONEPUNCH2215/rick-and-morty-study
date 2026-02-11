<?php

use App\Http\Controllers\RickAndMortyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RickAndMortyController::class, 'index']);

Route::get('/rick-and-morty', [RickAndMortyController::class, 'index']);
