<?php

namespace App\Http\Controllers;

use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        $featuredGames = Game::where('is_featured', true)
            ->with('products')
            ->orderBy('sort_order')
            ->get();

        $popularGames = Game::where('is_popular', true)
            ->with('products')
            ->orderBy('sort_order')
            ->get();

        $allGames = Game::with('products')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('featuredGames', 'popularGames', 'allGames'));
    }

    public function howTo()
    {
        return view('how-to');
    }

    public function faq()
    {
        return view('faq');
    }
}