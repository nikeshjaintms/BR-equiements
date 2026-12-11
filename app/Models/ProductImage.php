<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image',
        'alt_text',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image, 'img/')) {
            return asset($this->image);
        }

        return asset('uploads/products/' . $this->image);
    }
}
