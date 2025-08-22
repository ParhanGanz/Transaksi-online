<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id', 'product_id', 'qty', 'price', 'subtotal',
    ];

    public function transaction(): BelongsTo {
        return $this->belongsTo(Transaction::class);
    }

    // TransactionItem.php
public function product()
{
    return $this->belongsTo(Product::class);
}

}