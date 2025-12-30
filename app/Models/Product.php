<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'p_id'; // Primary key name

    protected $fillable = [
        'p_name',
        'p_desc',
        'p_price',
        'p_image',
        'c_id',
    ];

    // Relation with Category (optional)
    public function category()
    {
        return $this->belongsTo(Category::class, 'c_id', 'c_id');
    }
}
