<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    // Read all data
    public function index()
    {
        return response()->json(Genre::all(), 200);
    }

    // Create new data
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $genre = Genre::create([
            'name' => $request->name
        ]);

        return response()->json($genre, 201);
    }
}
