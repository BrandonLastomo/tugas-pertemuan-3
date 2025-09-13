<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function game(){
        $games = Game::with('categories')->get();
        return view('game', ['games' => $games]);
    }

    public function addGame(){
        $categories = Category::all();
        return view('addGame', compact('categories'));
    }

    public function addGameSubmit(Request $request){
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $game = Game::create([
            'title' => $validate['title'],
            'description' => $validate['description'] ?? null,
            'price' => $validate['price'],
        ]);

        $game->categories()->attach($validate['categories']);

        return view('game', ['games' => Game::all()]);
    }
}
