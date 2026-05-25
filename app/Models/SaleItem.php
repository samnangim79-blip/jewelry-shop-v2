<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id','inventory_item_id','jewelry_product_id','serial_no',
        'gold_rate','gross_weight','stone_weight','net_weight',
        'unit_price','making_charge','stone_charge','discount','total',
    ];

    public function sale(): BelongsTo          { return $this->belongsTo(Sale::class); }
    public function product(): BelongsTo       { return $this->belongsTo(JewelryProduct::class, 'jewelry_product_id'); }
    public function inventoryItem(): BelongsTo { return $this->belongsTo(InventoryItem::class); }
}
