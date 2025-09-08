<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
        'description',
        'price',
        'category_name',
        'usefor',
        'availability_status',
        'main_image_path',
        'provider_price',
        'gov_tax',
        'cost_to_get',
        'our_profit',
        'other_charges',
        'bill_image_1_path',
        'bill_image_2_path',
        'bill_image_3_path',
    ];

    // Optionally, if you want to create custom accessors for bill image array
    public function getBillImagesAttribute()
    {
        return array_filter([
            $this->bill_image_1_path,
            $this->bill_image_2_path,
            $this->bill_image_3_path,
        ]);
    }

    // You can also add helper methods if needed
    public function isAvailable()
    {
        return $this->availability_status === 'In Stock';
    }
    public function approval()
{
    return $this->hasOne(ProductApproval::class);
}

// app/Models/Product.php

public function feedbacks()
{
    return $this->hasMany(Feedback::class);
}


}
