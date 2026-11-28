<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    protected $fillable = ['loan_id', 'jenis_denda', 'jumlah_denda', 'status_bayar'];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}