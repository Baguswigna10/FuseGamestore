<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('items')
            ->where('is_active', true)
            ->get();
        
        return view('welcome', compact('games'));
    }

    public function show($slug)
    {
        $game = Game::with(['items' => function($query) {
            $query->where('is_active', true)->orderBy('price');
        }])->where('slug', $slug)->firstOrFail();

        return view('games.show', compact('game'));
    }
}
