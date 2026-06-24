<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'member_number', 'nis', 'nisn', 'name', 'class', 'major',
        'address', 'phone', 'email', 'photo', 'qr_code',
        'registered_at', 'expired_at', 'status',
    ];

    protected $casts = [
        'registered_at' => 'date',
        'expired_at' => 'date',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && file_exists(public_path('storage/' . $this->photo))) {
            return asset('storage/' . $this->photo);
        }
        return '';
    }

    public function getActiveBorrowingsCountAttribute(): int
    {
        return $this->borrowings()->where('status', 'borrowed')->count();
    }

    public function getUnpaidFinesAttribute()
    {
        return $this->fines()->where('status', 'unpaid')->sum('amount');
    }

    public static function generateNumber(): string
    {
        $prefix = 'ANG';
        $year = date('Y');
        $last = static::withTrashed()->whereYear('created_at', $year)->count();
        return $prefix . $year . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }
}
