<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'product_id',
        'phone',
        'first_name',
        'last_name',
        'address',
<<<<<<< HEAD
        'appartement',
        'postal_code',
        'city',
        'quantity',
        'color',
        'size',
=======
        'city',
        'quantity',
>>>>>>> dbd077b (first commit Patesserie)
        'total_price',
        'payment_method'
    ];

    // 🔹 Relation avec produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
