<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table="product";
     public function category(){
        return $this->hasOne(Category::class , 'id' , 'cat_id');
    }
    protected $fillable = [
        'name',
        'description',
        'production_date',
        'type',
        'price',
        'picture',
        'cat_id',
    ];
}
