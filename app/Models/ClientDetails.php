<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ClientCategory;
use App\Models\ClientSubCategory;

class ClientDetails extends Model
{
    use HasFactory;

    protected $table = 'client_details';

    protected $primaryKey = 'id';

    protected $fillable = [
        'category',
        'sub_category',
        'image',
        'logo_name',
    ];

    public function getCategory() {
        return $this->hasOne(ClientCategory::class,'id','category');
    }

    public function getSubcategory()
    {
        return $this->belongsTo(ClientSubCategory::class, 'sub_category', 'id');
    }

    public function subCategories()
    {
        return $this->belongsToMany(
            ClientSubCategory::class,
            'client_detail_sub_categories',
            'client_detail_id',
            'client_sub_category_id'
        )->withTimestamps();
    }
}
