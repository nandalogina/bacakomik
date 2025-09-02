<?php
namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Comment;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function show($comicSlug, $chapterSlug)
    {
        $chapter = Chapter::with(['comic', 'pages', 'comments.user'])
                         ->whereHas('comic', function ($q) use ($comicSlug) {
                             $q->where('slug', $comicSlug);
                         })
                         ->where('slug', $chapterSlug)
                         ->firstOrFail();

        $chapter->incrementViews();

        $prevChapter = $chapter->getPreviousChapter();
        $nextChapter = $chapter->getNextChapter();

        return view('reader.show', compact(
            'chapter', 
            'prevChapter', 
            'nextChapter'
        ));
    }

    public function storeComment(Request $request, Chapter $chapter)
    {
        $request->validate([
            'comment' => 'required|min:3|max:1000'
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'chapter_id' => $chapter->id,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}