<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    public const STATUSES = ['available','reserved','sold','transferred','repair','lost','in_transit'];

    protected $fillable = [
        'company_id','branch_id','warehouse_id','jewelry_product_id',
        'serial_no','barcode','rfid_tag',
        'gross_weight','stone_weight','net_weight','wastage_percent',
        'making_charge','stone_charge','cost_price','sale_price',
        'certificate_no','certificate_file','item_condition','stock_status','status',
    ];

    public function product(): BelongsTo   { return $this->belongsTo(JewelryProduct::class, 'jewelry_product_id'); }
    public function branch(): BelongsTo    { return $this->belongsTo(Branch::class); }
    public function warehouse(): BelongsTo { return $this->belongsTo(Warehouse::class); }
}
