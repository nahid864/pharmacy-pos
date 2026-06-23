<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSaleItem extends Model
{
    protected $table = 'shop_sale_items';

    protected $fillable = [
        'shop_sale_id',
        'product_id',
        'product_name',
        'sku',
        'unit_price',
        'quantity',
        'line_total',
    ];

    public function sale()
    {
        return $this->belongsTo(ShopSale::class, 'shop_sale_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
