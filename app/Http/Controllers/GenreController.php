<?php

namespace App\Http\Controllers;

use App\Models\genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $genres = genre::get();
        return view ('genre.index', compact('genres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('genre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => "required|regex:/[a-zA-Z]+$/"
        ]);

        genre::create([
            'name'=>request('name')
        ]);

        return redirect()->route('genre.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(genre $genre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(genre $genre)
    {
        $genre = genre::findOrFail($genre->id);
        return view("genre.edit", compact("genre"));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, genre $genre)
    {
        $request->validate([
            'name' => "required|regex:/[a-zA-Z]+$/"
        ]);

        $genre = genre::findOrFail($genre->id);
        $genre->update([
            "name"=>request("name")
        ]);
        return redirect()->route("genre.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(genre $genre)
    {
        //
    }
}
