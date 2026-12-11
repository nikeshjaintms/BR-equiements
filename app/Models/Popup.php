<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Popup extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'link',
        'pc_width',
        'pc_height',
        'mobile_width',
        'mobile_height',
        'is_active',
    ];

    protected $casts = [
        'pc_width' => 'integer',
        'pc_height' => 'integer',
        'mobile_width' => 'integer',
        'mobile_height' => 'integer',
        'is_active' => 'boolean',
    ];
}
