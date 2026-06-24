<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    protected $fillable = [
        'return_id', 'member_id', 'amount', 'late_days',
        'rate_per_day', 'status', 'paid_at', 'paid_by', 'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'rate_per_day' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function return(): BelongsTo
    {
        return $this->belongsTo(ReturnBook::class, 'return_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function paidByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
