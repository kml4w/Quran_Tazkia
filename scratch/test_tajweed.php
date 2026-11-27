<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Http;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$res = Http::get('https://api.quran.com/api/v4/verses/by_chapter/1?words=true&word_fields=text_uthmani_tajweed&language=id&per_page=5');
print_r(json_decode($res->body(), true)['verses'][1]['words'][3]);
