<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id','jewelry_product_id','inventory_item_id',
        'serial_no','gross_weight','stone_weight','net_weight',
        'cost_price','making_charge','stone_charge','total',
    ];

    public function purchase(): BelongsTo { return $this->belongsTo(Purchase::class); }
    public function product(): BelongsTo  { return $this->belongsTo(JewelryProduct::class, 'jewelry_product_id'); }
}
