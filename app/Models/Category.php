<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'code', 'description', 'color', 'status'];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    public function getActiveBooksCountAttribute(): int
    {
        return $this->books()->where('status', 'available')->count();
    }
}
