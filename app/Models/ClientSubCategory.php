<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\ClientCategory;

class ClientSubCategory extends Model
{
    use HasFactory;

    protected $table = 'client_sub_categories';

    protected $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'sub_category',
        'slug',
    ];

    protected static function boot() {
        parent::boot();

        static::creating(function ($question) {
            if (empty($question->slug)) {
                $question->slug = Str::slug($question->sub_category);
            }
        });
    }

    public function getCategory() {
        return $this->hasOne(ClientCategory::class,'id','category_id');
    }

    public function getClientDetails() {
        return $this->hasMany(ClientDetails::class,'sub_category','id');
    }

    public function clients()
    {
        return $this->belongsToMany(
            ClientDetails::class,
            'client_detail_sub_categories',
            'client_sub_category_id',
            'client_detail_id'
        )->withTimestamps();
    }
}
