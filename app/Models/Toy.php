<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Category; // <-- Gunakan alamat lengkap seperti ini

class Toy extends Model
{
protected $fillable = ['category_id', 'name', 'material', 'price', 'image', 'description'];
    public function category(): BelongsTo 
    {
        return $this->belongsTo(Category::class);
    }
    
}