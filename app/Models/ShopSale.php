<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSale extends Model
{
    protected $table = 'shop_sales';

    protected $fillable = [
        'invoice_no',
        'customer_name',
        'customer_mobile',
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'commission_type',
        'commission_value',
        'commission_amount',
        'total',
        'paid',
        'payment_method',
        'created_by',
        'note',
    ];

    public function items()
    {
        return $this->hasMany(ShopSaleItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
