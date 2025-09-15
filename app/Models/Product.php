<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'supplier_id', // tambahin biar bisa mass assign
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    // relasi ke Category (Many to One)
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // relasi ke Supplier (Many to One)
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}