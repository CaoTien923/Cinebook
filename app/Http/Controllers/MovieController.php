<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of movies
     */
    public function index()
    {
        $movies = Movie::orderBy('release_date', 'desc')->get();
        return view('movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new movie
     */
    public function create()
    {
        return view('movies.create');
    }

    /**
     * Store a newly created movie
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'language' => 'required|string|max:50',
            'duration' => 'required|integer|min:1',
            'release_date' => 'required|date',
            'status' => 'required|in:upcoming,now_showing,ended',
            'poster' => 'nullable|string|max:255',
            'trailer_link' => 'nullable|url|max:255',
            'synopsis' => 'nullable|string',
            'rating_average' => 'nullable|numeric|min:0|max:5',
        ]);

        Movie::create($request->all());

        return redirect()->route('movies.index')
            ->with('success', 'Movie created successfully!');
    }

    /**
     * Display the specified movie
     */
    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    /**
     * Show the form for editing the specified movie
     */
    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    /**
     * Update the specified movie
     */
    public function update(Request $request, Movie $movie)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'language' => 'required|string|max:50',
            'duration' => 'required|integer|min:1',
            'release_date' => 'required|date',
            'status' => 'required|in:upcoming,now_showing,ended',
            'poster' => 'nullable|string|max:255',
            'trailer_link' => 'nullable|url|max:255',
            'synopsis' => 'nullable|string',
            'rating_average' => 'nullable|numeric|min:0|max:5',
        ]);

        $movie->update($request->all());

        return redirect()->route('movies.index')
            ->with('success', 'Movie updated successfully!');
    }

    /**
     * Remove the specified movie
     */
    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('movies.index')
            ->with('success', 'Movie deleted successfully!');
    }
}