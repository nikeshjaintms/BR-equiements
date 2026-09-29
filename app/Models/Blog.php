<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'author',
        'short_description',
        'description',
        'image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    /**
     * Scope for active published articles
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Get image URL with fallback
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path('uploads/blogs/' . $this->image))) {
            return asset('uploads/blogs/' . $this->image);
        }
        return asset('img/services/direct_system_on_struture.jpg');
    }

    /**
     * Estimated read time in minutes
     */
    public function getReadTimeAttribute()
    {
        $words = str_word_count(strip_tags($this->description ?? ''));
        $minutes = ceil($words / 200);
        return max(1, $minutes);
    }
}
