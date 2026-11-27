<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tafsir extends Model
{
    protected $fillable = [
        'surah_id',
        'ayah_number',
        'tafsir_key',
        'language',
        'author_name',
        'text',
    ];
}
