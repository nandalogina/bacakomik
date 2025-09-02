<?php
namespace App\Http\Controllers;

use App\Models\Comic;
use Illuminate\Http\Request;

class ComicController extends Controller
{
    public function index()
    {
        $comics = Comic::with(['genres', 'user'])
                      ->latest()
                      ->paginate(20);

        return view('comics.index', compact('comics'));
    }

    public function show($slug)
    {
        $comic = Comic::with(['chapters', 'genres', 'user'])
                     ->where('slug', $slug)
                     ->firstOrFail();

        $comic->incrementViews();

        $isFavorited = auth()->check() && $comic->isFavoritedBy(auth()->user());

        return view('comics.show', compact('comic', 'isFavorited'));
    }
}