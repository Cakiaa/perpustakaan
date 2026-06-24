<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'isbn', 'title', 'author', 'publisher', 'publish_year',
        'category_id', 'shelf_id', 'stock', 'available_stock', 'cover',
        'description', 'language', 'pages', 'weight', 'barcode', 'qr_code',
        'rating', 'rating_count', 'status',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function shelf(): BelongsTo
    {
        return $this->belongsTo(Shelf::class);
    }

    public function borrowingDetails(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover && file_exists(public_path('storage/' . $this->cover))) {
            return asset('storage/' . $this->cover);
        }
        return '';
    }

    public function isAvailable(): bool
    {
        return $this->available_stock > 0 && $this->status === 'available';
    }

    public static function generateCode(): string
    {
        $prefix = 'BK';
        $year = date('Y');
        $last = static::withTrashed()->whereYear('created_at', $year)->count();
        return $prefix . $year . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }
}
