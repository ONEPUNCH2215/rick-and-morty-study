<?php

namespace App\Http\Controllers;

use App\Models\RickAndMorty;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

        $localCharacters = RickAndMorty::when($name, function ($q) use ($name) {
            $q->where('name', 'like', '%' . $name . '%');
        })->get();

        $response = Http::get('https://rickandmortyapi.com/api/character', $query);

        $error = null;
        if (!$response->ok()) {
            $error = 'API request failed. Please try again.';
        }

        $characters = $response->json('results') ?? [];
        $info = $response->json('info') ?? [];

        return view('rick-and-morty', [
            'localCharacters' => $localCharacters,
            'characters' => $characters,
            'info' => $info,
            'name' => $name,
            'error' => $error,
            'currentPage' => $page,
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $query = RickAndMorty::query();
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->query('name') . '%');
        }

        if ($request->filled('species')) {
            $query->where('species', $request->query('species'));
        }

        return response()->json($query->paginate($perPage));
    }

    public function apiShow(RickAndMorty $rickAndMorty): JsonResponse
    {
        return response()->json($rickAndMorty);
    }

    public function apiStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'api_id' => 'nullable|integer|unique:rick_and_morties,api_id',
            'name' => 'required|string|max:255',
            'status' => 'nullable|string|max:255',
            'species' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'api_created_at' => 'nullable|date',
        ]);

        $character = RickAndMorty::create($validated);

        return response()->json($character, 201);
    }

    public function apiUpdate(Request $request, RickAndMorty $rickAndMorty): JsonResponse
    {
        $validated = $request->validate([
            'api_id' => 'nullable|integer|unique:rick_and_morties,api_id,' . $rickAndMorty->id,
            'name' => 'sometimes|required|string|max:255',
            'status' => 'nullable|string|max:255',
            'species' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'api_created_at' => 'nullable|date',
        ]);

        $rickAndMorty->fill($validated);
        $rickAndMorty->save();

        return response()->json($rickAndMorty);
    }

    public function apiDestroy(RickAndMorty $rickAndMorty): JsonResponse
    {
        $rickAndMorty->delete();

        return response()->json(['deleted' => true]);
    }

    public function apiSyncFromPublicApi(): JsonResponse
    {
        $nextUrl = 'https://rickandmortyapi.com/api/character';
        $synced = 0;

        while ($nextUrl) {
            $response = Http::timeout(15)->get($nextUrl);
            if (!$response->ok()) {
                return response()->json([
                    'error' => 'Failed to fetch from the public API.',
                    'status' => $response->status(),
                ], 502);
            }

            $payload = $response->json();
            $results = $payload['results'] ?? [];

            foreach ($results as $character) {
                $apiCreatedAt = null;
                if (!empty($character['created'])) {
                    $apiCreatedAt = Carbon::parse($character['created']);
                }

                RickAndMorty::updateOrCreate(
                    ['api_id' => $character['id'] ?? null],
                    [
                        'name' => $character['name'] ?? '',
                        'status' => $character['status'] ?? null,
                        'species' => $character['species'] ?? null,
                        'type' => $character['type'] ?? null,
                        'gender' => $character['gender'] ?? null,
                        'origin' => $character['origin']['name'] ?? null,
                        'location' => $character['location']['name'] ?? null,
                        'image' => $character['image'] ?? null,
                        'url' => $character['url'] ?? null,
                        'api_created_at' => $apiCreatedAt,
                    ]
                );

                $synced++;
            }

            $nextUrl = $payload['info']['next'] ?? null;
        }

        return response()->json(['synced' => $synced]);
    }
}
