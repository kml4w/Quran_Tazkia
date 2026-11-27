<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tatbhiq extends Model
{
    protected $fillable = [
        'surah_id',
        'ayah_number',
        'tatbhiq_key',
        'author_name',
        'title',
        'points',
    ];

    protected $casts = [
        'points' => 'array',
    ];
}
