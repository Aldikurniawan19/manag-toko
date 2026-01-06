<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Toy; // <-- Gunakan alamat lengkap seperti ini

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function toys(): HasMany
    {
        return $this->hasMany(Toy::class);
    }
}