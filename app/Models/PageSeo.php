<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    use HasFactory;

    protected $table = 'page_seos';

    protected $fillable = [
        'page_name',
        'page_label',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
    ];

    /**
     * Helper to get SEO data for a specific page by name
     */
    public static function getForPage(string $pageName)
    {
        return static::where('page_name', $pageName)->first();
    }
}
