<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'reservation_number', 'member_id', 'book_id', 'user_id',
        'reservation_date', 'expired_date', 'status', 'notes', 'rejection_reason',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'expired_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateNumber(): string
    {
        $prefix = 'RSV';
        $date = date('Ymd');
        $last = static::whereDate('created_at', today())->count();
        return $prefix . $date . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
    }
}
