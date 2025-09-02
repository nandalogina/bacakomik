<?php
namespace App\Http\Controllers;

use App\Models\Comic;
use App\Models\Chapter;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $popularComics = Comic::popular()->limit(12)->get();
        $latestComics = Comic::latest()->limit(12)->get();
        $latestChapters = Chapter::with('comic')
                                ->latest()
                                ->limit(20)
                                ->get();
        $genres = Genre::all();

        return view('home', compact(
            'popularComics', 
            'latestComics', 
            'latestChapters',
            'genres'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $genre = $request->get('genre');
        $status = $request->get('status');

        $comics = Comic::query()
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('author', 'LIKE', "%{$query}%");
            })
            ->when($genre, function ($q) use ($genre) {
                $q->whereHas('genres', function ($g) use ($genre) {
                    $g->where('slug', $genre);
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->paginate(20);

        $genres = Genre::all();

        return view('search', compact('comics', 'genres', 'query', 'genre', 'status'));
    }
}