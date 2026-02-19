<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rick and Morty API</title>
    <link rel="stylesheet" href="{{ asset('css/rick-and-morty.css') }}">
</head>
<body>
    <div class="container">
        <h1>Rick and Morty API</h1>
        
        <form method="GET" action="{{ url('/rick-and-morty') }}" class="search-form">
            <input 
                type="text" 
                name="name" 
                value="{{ $name }}" 
                placeholder="Search by name..."
                class="search-input"
            >
            <button type="submit" class="search-btn">Search</button>
        </form>

        @if ($error ?? false)
            <div class="error-message">{{ $error }}</div>
        @endif

        @if (empty($characters) && ($localCharacters->isEmpty() ?? true))
            <p class="no-results">No characters found.</p>
        @else
            <div class="character-grid">
                @foreach ($localCharacters ?? [] as $character)
                    <div class="character-card">
                        <div class="card-image">
                            <img src="{{ $character->image ?? 'https://via.placeholder.com/300x300?text=No+Image' }}" alt="{{ $character->name }}">
                            <span class="status-badge status-{{ strtolower($character->status ?? 'unknown') }}">
                                {{ $character->status ?? 'Unknown' }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">
                                {{ $character->name }}
                            </h3>
                            <p class="card-species">{{ $character->species ?? '-' }}</p>
                            <div class="card-details">
                                <p><strong>Gender:</strong> {{ $character->gender ?? '-' }}</p>
                                <p><strong>Origin:</strong> {{ $character->origin ?? '-' }}</p>
                                <p><strong>Location:</strong> {{ $character->location ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach


                {{-- Public API Characters --}}
                @foreach ($characters as $character)
                    <div class="character-card">
                        <div class="card-image">
                            <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}">
                            <span class="status-badge status-{{ strtolower($character['status']) }}">
                                {{ $character['status'] }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">{{ $character['name'] }}</h3>
                            <p class="card-species">{{ $character['species'] }}</p>
                            <div class="card-details">
                                <p><strong>Gender:</strong> {{ $character['gender'] }}</p>
                                <p><strong>Origin:</strong> {{ $character['origin']['name'] }}</p>
                                <p><strong>Location:</strong> {{ $character['location']['name'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                @if ($info['prev'] ?? false)
                    <a href="{{ url('/rick-and-morty') }}?page={{ $currentPage - 1 }}&name={{ $name ?? '' }}" class="pagination-btn">← Previous</a>
                @else
                    <button class="pagination-btn" disabled>← Previous</button>
                @endif

                <span class="pagination-info">Page {{ $currentPage }} of {{ $info['pages'] ?? 1 }}</span>

                @if ($info['next'] ?? false)
                    <a href="{{ url('/rick-and-morty') }}?page={{ $currentPage + 1 }}&name={{ $name ?? '' }}" class="pagination-btn">Next →</a>
                @else
                    <button class="pagination-btn" disabled>Next →</button>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
