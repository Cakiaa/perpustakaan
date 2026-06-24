<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReturnBook extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'return_number', 'borrowing_id', 'user_id',
        'return_date', 'late_days', 'fine_amount', 'fine_status', 'notes',
    ];

    protected $casts = [
        'return_date' => 'date',
        'fine_amount' => 'decimal:2',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class, 'return_id');
    }

    public static function generateNumber(): string
    {
        $prefix = 'KBL';
        $date = date('Ymd');
        $last = static::whereDate('created_at', today())->count();
        return $prefix . $date . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
    }
}
