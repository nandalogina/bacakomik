<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'comic_id', 'title', 'slug', 'chapter_number', 'views', 'user_id'
    ];

    protected $casts = [
        'chapter_number' => 'integer',
        'views' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($chapter) {
            if (empty($chapter->slug)) {
                $chapter->slug = Str::slug($chapter->title);
            }
        });
    }

    // Relationships
    public function comic()
    {
        return $this->belongsTo(Comic::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pages()
    {
        return $this->hasMany(ComicPage::class)->orderBy('page_number');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    // Helper methods
    public function incrementViews()
    {
        $this->increment('views');
    }

    public function getPreviousChapter()
    {
        return $this->comic->chapters()
                   ->where('chapter_number', '<', $this->chapter_number)
                   ->orderByDesc('chapter_number')
                   ->first();
    }

    public function getNextChapter()
    {
        return $this->comic->chapters()
                   ->where('chapter_number', '>', $this->chapter_number)
                   ->orderBy('chapter_number')
                   ->first();
    }
}