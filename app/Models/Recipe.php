<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recipe extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopefilter($query,$filter){
        if(isset($filter['category'])){
            $query->whereHas('category', function ($catequery) use ($filter){
                $catequery->where('name',$filter['category']);
            });
        }
    }
}
