<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory, BelongsToCompany;

    public $timestamps = true;

    protected $fillable = [
        'company_id','branch_id','warehouse_id','inventory_item_id','jewelry_product_id',
        'movement_type','reference_type','reference_id',
        'qty_in','qty_out','weight_in','weight_out','note','created_by',
    ];

    public function inventoryItem(): BelongsTo { return $this->belongsTo(InventoryItem::class); }
    public function product(): BelongsTo       { return $this->belongsTo(JewelryProduct::class, 'jewelry_product_id'); }
    public function branch(): BelongsTo        { return $this->belongsTo(Branch::class); }
    public function warehouse(): BelongsTo     { return $this->belongsTo(Warehouse::class); }
    public function user(): BelongsTo          { return $this->belongsTo(User::class, 'created_by'); }
}
