<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Borrowing extends Model
{
    protected $fillable = [
        'borrow_number', 'member_id', 'user_id',
        'borrow_date', 'due_date', 'return_date', 'status', 'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function return(): HasOne
    {
        return $this->hasOne(ReturnBook::class);
    }

    public function getLateDaysAttribute(): int
    {
        $today = Carbon::today();
        if ($this->status === 'returned' && $this->return_date) {
            $diff = $this->return_date->diffInDays($this->due_date, false);
            return $diff < 0 ? abs($diff) : 0;
        }
        if ($today->gt($this->due_date)) {
            return $today->diffInDays($this->due_date);
        }
        return 0;
    }

    public function isOverdue(): bool
    {
        return $this->status === 'borrowed' && Carbon::today()->gt($this->due_date);
    }

    public static function generateNumber(): string
    {
        $prefix = 'PJM';
        $date = date('Ymd');
        $last = static::whereDate('created_at', today())->count();
        return $prefix . $date . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
    }
}
