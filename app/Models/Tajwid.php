<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tajwid extends Model
{
    protected $fillable = [
        'category',
        'category_color',
        'order_num',
        'rule_number',
        'rule_name',
        'description',
        'huruf_title',
        'huruf_arabic',
        'contoh_title',
        'contoh_arabic',
    ];
}
