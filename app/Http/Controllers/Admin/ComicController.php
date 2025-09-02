<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ComicController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin|editor');
    }

    public function index()
    {
        $comics = Comic::with(['user', 'genres'])
                      ->latest()
                      ->paginate(20);

        return view('admin.comics.index', compact('comics'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.comics.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'synopsis' => 'required',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|max:255',
            'artist' => 'nullable|max:255',
            'status' => 'required|in:ongoing,completed,hiatus',
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,id'
        ]);

        // Upload cover image
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Resize image
            $img = Image::make($image)->resize(400, 600)->encode();
            Storage::disk('public')->put('comics/covers/' . $filename, $img);
            $coverPath = 'comics/covers/' . $filename;
        }

        $comic = Comic::create([
            'title' => $request->title,
            'synopsis' => $request->synopsis,
            'cover_image' => $coverPath,
            'author' => $request->author,
            'artist' => $request->artist,
            'status' => $request->status,
            'user_id' => auth()->id()
        ]);

        $comic->genres()->sync($request->genres);

        return redirect()->route('admin.comics.index')
                        ->with('success', 'Komik berhasil ditambahkan!');
    }

    public function show(Comic $comic)
    {
        $comic->load(['chapters', 'genres', 'user']);
        return view('admin.comics.show', compact('comic'));
    }

    public function edit(Comic $comic)
    {
        $genres = Genre::all();
        return view('admin.comics.edit', compact('comic', 'genres'));
    }

    public function update(Request $request, Comic $comic)
    {
        $request->validate([
            'title' => 'required|max:255',
            'synopsis' => 'required',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|max:255',
            'artist' => 'nullable|max:255',
            'status' => 'required|in:ongoing,completed,hiatus',
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,id'
        ]);

        // Upload new cover if provided
        $coverPath = $comic->cover_image;
        if ($request->hasFile('cover_image')) {
            // Delete old cover
            if ($comic->cover_image) {
                Storage::disk('public')->delete($comic->cover_image);
            }
            
            $image = $request->file('cover_image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            $img = Image::make($image)->resize(400, 600)->encode();
            Storage::disk('public')->put('comics/covers/' . $filename, $img);
            $coverPath = 'comics/covers/' . $filename;
        }

        $comic->update([
            'title' => $request->title,
            'synopsis' => $request->synopsis,
            'cover_image' => $coverPath,
            'author' => $request->author,
            'artist' => $request->artist,
            'status' => $request->status,
        ]);

        $comic->genres()->sync($request->genres);

        return redirect()->route('admin.comics.index')
                        ->with('success', 'Komik berhasil diperbarui!');
    }

    public function destroy(Comic $comic)
    {
        // Delete cover image
        if ($comic->cover_image) {
            Storage::disk('public')->delete($comic->cover_image);
        }

        // Delete all chapter images
        foreach ($comic->chapters as $chapter) {
            foreach ($chapter->pages as $page) {
                Storage::disk('public')->delete($page->image_path);
            }
        }

        $comic->delete();

        return redirect()->route('admin.comics.index')
                        ->with('success', 'Komik berhasil dihapus!');
    }
}