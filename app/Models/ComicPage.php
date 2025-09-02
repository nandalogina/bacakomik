<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComicPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id', 'image_path', 'page_number'
    ];

    protected $casts = [
        'page_number' => 'integer',
    ];

    // Relationships
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    // Helper methods
    public function getImageUrl()
    {
        return asset('storage/' . $this->image_path);
    }
}