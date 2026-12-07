<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name'];

    // Capitalize category name when retrieving
    public function getNameAttribute($value): string
    {
        return Str::title($value);
    }

    // Capitalize category name before saving
    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = Str::title(trim($value));
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
