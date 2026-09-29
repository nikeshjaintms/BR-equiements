<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GalleryCategory;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';

    protected $primaryKey = 'id';

    protected $fillable = [
        // 'category',
        'image',
        'image_name',
    ];

    // protected $casts = [
    //     'image' => 'array',
    // ];
    // public function getCategory() {
    //     return $this->hasOne(GalleryCategory::class,'id','category');
    // }
    
}
