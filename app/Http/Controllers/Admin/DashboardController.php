<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Chapter;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin|editor');
    }

    public function index()
    {
        $stats = [
            'total_comics' => Comic::count(),
            'total_chapters' => Chapter::count(),
            'total_users' => User::count(),
            'total_comments' => Comment::count(),
        ];

        $latestComics = Comic::latest()->limit(5)->get();
        $latestChapters = Chapter::with('comic')->latest()->limit(10)->get();
        $topComics = Comic::popular()->limit(10)->get();

        return view('admin.dashboard', compact(
            'stats', 
            'latestComics', 
            'latestChapters', 
            'topComics'
        ));
    }
}