<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
      use HasFactory;

    protected $fillable = [
        'code', 'user_id', 'transacted_at',
        'subtotal', 'discount_total', 'total_price',
        'paid_amount', 'change_amount', 'status', 'notes',
    ];

    protected $casts = [
        'transacted_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

