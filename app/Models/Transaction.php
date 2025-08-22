<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'code', 'user_id', 'transacted_at', 'total_price',
        'paid_amount', 'change_amount', 'status', 'notes',
    ];

    protected $casts = [
        'transacted_at' => 'datetime',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

   // Transaction.php
public function items()
{
    return $this->hasMany(TransactionItem::class);
}

}