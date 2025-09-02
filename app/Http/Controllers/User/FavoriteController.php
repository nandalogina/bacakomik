<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $favorites = auth()->user()
                          ->favorites()
                          ->with('comic.genres')
                          ->latest()
                          ->paginate(20);

        return view('user.favorites', compact('favorites'));
    }

    public function toggle(Comic $comic)
    {
        $favorite = Favorite::where([
            'user_id' => auth()->id(),
            'comic_id' => $comic->id
        ])->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Komik dihapus dari favorit!';
            $status = 'removed';
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'comic_id' => $comic->id
            ]);
            $message = 'Komik ditambahkan ke favorit!';
            $status = 'added';
        }

        if (request()->ajax()) {
            return response()->json([
                'status' => $status,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }
}