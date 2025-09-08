<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'country', 'street_address', 'apartment',
        'town_city', 'postcode_zip', 'phone', 'email',
        'subtotal', 'delivery', 'discount', 'total', 'payment_method',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

