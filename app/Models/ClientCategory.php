<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ClientCategory extends Model
{
    use HasFactory;

    protected $table = 'client_categories';

    protected $primaryKey = 'id';

    protected $fillable = [
        'category_name',
        'slug',
        'image',
    ];

    public function getSubcategory()
    {
        return $this->hasMany(ClientSubCategory::class, 'category_id', 'id');
    }

    protected static function boot() {
        parent::boot();

        static::creating(function ($question) {
            $question->slug = Str::slug($question->category_name);
        });
    }
}
