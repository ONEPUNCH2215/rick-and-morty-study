<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class RickAndMortyController extends Controller
{
    public function index(): View
    {
        $name = request()->query('name', '');
        $page = request()->query('page', 1);
        $query = ['page' => $page];

        if (!empty($name)) {
            $query['name'] = $name;
        }

        $response = Http::get('https://rickandmortyapi.com/api/character', $query);

        $error = null;
        if (!$response->ok()) {
            $error = 'API request failed. Please try again.';
        }

        $characters = $response->json('results') ?? [];
        $info = $response->json('info') ?? [];

        return view('rick-and-morty', [
            'characters' => $characters,
            'info' => $info,
            'name' => $name,
            'error' => $error,
            'currentPage' => $page,
        ]);
    }
}
