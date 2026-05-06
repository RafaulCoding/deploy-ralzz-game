<?php

namespace App\Http\Controllers;

use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('products')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('games.index', compact('games'));
    }

    public function show($slug)
    {
        $game = Game::where('slug', $slug)
            ->with(['products' => function ($q) {
                $q->where('is_active', true)->orderBy('price');
            }])
            ->firstOrFail();

        $relatedGames = Game::where('slug', '!=', $slug)
            ->where('category', $game->category)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('games.show', compact('game', 'relatedGames'));
    }
}