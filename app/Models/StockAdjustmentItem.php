<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_adjustment_id','inventory_item_id','jewelry_product_id',
        'adjustment_type','qty','weight','note',
    ];

    public function adjustment(): BelongsTo     { return $this->belongsTo(StockAdjustment::class, 'stock_adjustment_id'); }
    public function inventoryItem(): BelongsTo  { return $this->belongsTo(InventoryItem::class); }
    public function product(): BelongsTo        { return $this->belongsTo(JewelryProduct::class, 'jewelry_product_id'); }
}
