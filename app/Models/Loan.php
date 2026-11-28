<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'kode_pinjam', 'user_id', 'tanggal_pinjam',
        'tanggal_kembali_seharusnya', 'tanggal_kembali', 'status_peminjaman',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_seharusnya' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function isOverdue(): bool
{
    return $this->status_peminjaman === 'dipinjam'
        && now()->startOfDay()->gt($this->tanggal_kembali_seharusnya);
}

    public function lateDays(?\Illuminate\Support\Carbon $until = null): int
{
        $until = ($until ?? now())->copy()->startOfDay();
        $due = $this->tanggal_kembali_seharusnya->copy()->startOfDay();

    return max(0, (int) $due->diffInDays($until, false));
}
}