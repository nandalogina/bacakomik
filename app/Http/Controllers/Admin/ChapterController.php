<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Chapter;
use App\Models\ComicPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ChapterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin|editor');
    }

    public function index(Comic $comic)
    {
        $chapters = $comic->chapters()->with('user')->paginate(20);
        return view('admin.chapters.index', compact('comic', 'chapters'));
    }

    public function create(Comic $comic)
    {
        $nextChapterNumber = $comic->chapters()->max('chapter_number') + 1;
        return view('admin.chapters.create', compact('comic', 'nextChapterNumber'));
    }

    public function store(Request $request, Comic $comic)
    {
        $request->validate([
            'title' => 'required|max:255',
            'chapter_number' => 'required|integer|min:1|unique:chapters,chapter_number,NULL,id,comic_id,' . $comic->id,
            'pages' => 'required|array|min:1',
            'pages.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $chapter = Chapter::create([
            'comic_id' => $comic->id,
            'title' => $request->title,
            'chapter_number' => $request->chapter_number,
            'user_id' => auth()->id()
        ]);

        // Upload pages
        if ($request->hasFile('pages')) {
            foreach ($request->file('pages') as $index => $page) {
                $filename = time() . '_' . $chapter->id . '_' . ($index + 1) . '.' . $page->getClientOriginalExtension();
                
                // Optimize image
                $img = Image::make($page)->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode();
                
                $path = 'comics/pages/' . $filename;
                Storage::disk('public')->put($path, $img);

                ComicPage::create([
                    'chapter_id' => $chapter->id,
                    'image_path' => $path,
                    'page_number' => $index + 1
                ]);
            }
        }

        return redirect()->route('admin.comics.chapters.index', $comic)
                        ->with('success', 'Chapter berhasil ditambahkan!');
    }

    public function show(Comic $comic, Chapter $chapter)
    {
        $chapter->load('pages');
        return view('admin.chapters.show', compact('comic', 'chapter'));
    }

    public function edit(Comic $comic, Chapter $chapter)
    {
        return view('admin.chapters.edit', compact('comic', 'chapter'));
    }

    public function update(Request $request, Comic $comic, Chapter $chapter)
    {
        $request->validate([
            'title' => 'required|max:255',
            'chapter_number' => 'required|integer|min:1|unique:chapters,chapter_number,' . $chapter->id . ',id,comic_id,' . $comic->id,
            'pages' => 'nullable|array',
            'pages.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $chapter->update([
            'title' => $request->title,
            'chapter_number' => $request->chapter_number,
        ]);

        // Add new pages if provided
        if ($request->hasFile('pages')) {
            $maxPageNumber = $chapter->pages()->max('page_number') ?? 0;
            
            foreach ($request->file('pages') as $index => $page) {
                $filename = time() . '_' . $chapter->id . '_' . ($maxPageNumber + $index + 1) . '.' . $page->getClientOriginalExtension();
                
                $img = Image::make($page)->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode();
                
                $path = 'comics/pages/' . $filename;
                Storage::disk('public')->put($path, $img);

                ComicPage::create([
                    'chapter_id' => $chapter->id,
                    'image_path' => $path,
                    'page_number' => $maxPageNumber + $index + 1
                ]);
            }
        }

        return redirect()->route('admin.comics.chapters.index', $comic)
                        ->with('success', 'Chapter berhasil diperbarui!');
    }

    public function destroy(Comic $comic, Chapter $chapter)
    {
        // Delete all page images
        foreach ($chapter->pages as $page) {
            Storage::disk('public')->delete($page->image_path);
        }

        $chapter->delete();

        return redirect()->route('admin.comics.chapters.index', $comic)
                        ->with('success', 'Chapter berhasil dihapus!');
    }

    public function deletePage(ComicPage $page)
    {
        Storage::disk('public')->delete($page->image_path);
        $page->delete();

        return back()->with('success', 'Halaman berhasil dihapus!');
    }
}