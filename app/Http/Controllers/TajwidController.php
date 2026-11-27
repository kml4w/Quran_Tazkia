<?php

namespace App\Http\Controllers;

use App\Models\Tajwid;

class TajwidController extends Controller
{
    public function index()
    {
        $tajwids = Tajwid::orderBy('order_num')->get()->groupBy('category');

        return view('tajwid.index', compact('tajwids'));
    }
}
