<?php

namespace App\Http\Controllers;

use App\Models\Destination;

class HomeController extends Controller
{
    public function __invoke()
    {
        $destinations = Destination::query()
            ->with('category')
            ->where('is_published', true)
            ->orderBy('display_order')
            ->get();

        return view('home', compact('destinations'));
    }
}
