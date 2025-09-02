<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ComicController as AdminComicController;
use App\Http\Controllers\Admin\ChapterController as AdminChapterController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\GenreController as AdminGenreController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/comics', [ComicController::class, 'index'])->name('comics.index');
Route::get('/comics/{slug}', [ComicController::class, 'show'])->name('comics.show');
Route::get('/read/{comic}/{chapter}', [ReaderController::class, 'show'])->name('reader.show');

// Auth routes
Auth::routes(['register' => true]); // Set false jika mau disable registrasi

// User routes
Route::middleware(['auth'])->group(function () {
    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/comics/{comic}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    
    
    // Comments
    Route::get('/my-comments', [App\Http\Controllers\User\CommentController::class, 'index'])->name('user.comments.index');
    Route::post('/chapters/{chapter}/comments', [App\Http\Controllers\User\CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/{comment}/edit', [App\Http\Controllers\User\CommentController::class, 'edit'])->name('user.comments.edit');
    Route::put('/comments/{comment}', [App\Http\Controllers\User\CommentController::class, 'update'])->name('user.comments.update');
    Route::delete('/comments/{comment}', [App\Http\Controllers\User\CommentController::class, 'destroy'])->name('comments.destroy');
});

// Admin routes
Route::middleware(['auth', 'role:admin|editor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Comics management
    Route::resource('comics', AdminComicController::class);
    Route::get('comics/{comic}/chapters', [AdminChapterController::class, 'index'])->name('comics.chapters.index');
    Route::get('comics/{comic}/chapters/create', [AdminChapterController::class, 'create'])->name('comics.chapters.create');
    Route::post('comics/{comic}/chapters', [AdminChapterController::class, 'store'])->name('comics.chapters.store');
    Route::get('comics/{comic}/chapters/{chapter}', [AdminChapterController::class, 'show'])->name('comics.chapters.show');
    Route::get('comics/{comic}/chapters/{chapter}/edit', [AdminChapterController::class, 'edit'])->name('comics.chapters.edit');
    Route::put('comics/{comic}/chapters/{chapter}', [AdminChapterController::class, 'update'])->name('comics.chapters.update');
    Route::delete('comics/{comic}/chapters/{chapter}', [AdminChapterController::class, 'destroy'])->name('comics.chapters.destroy');
    Route::delete('pages/{page}', [AdminChapterController::class, 'deletePage'])->name('pages.destroy');
    
    // Genres management
    Route::resource('genres', AdminGenreController::class)->except(['show']);
});

// Admin only routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class);
});