<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RickAndMorty extends Model
{
    protected $table = 'rick_and_morties';

    protected $fillable = [
        'api_id',
        'name',
        'status',
        'species',
        'type',
        'gender',
        'origin',
        'location',
        'image',
        'url',
        'api_created_at',
    ];

    protected $casts = [
        'api_created_at' => 'datetime',
    ];
}
