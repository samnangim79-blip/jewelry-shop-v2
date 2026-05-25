<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    public const STATUSES = ['draft','received','cancelled'];

    protected $fillable = [
        'company_id','branch_id','warehouse_id','supplier_id',
        'purchase_no','purchase_date','purchase_type',
        'subtotal','discount','tax','grand_total','paid_amount','due_amount',
        'payment_status','status','created_by',
    ];

    protected $casts = ['purchase_date' => 'date'];

    public function items(): HasMany      { return $this->hasMany(PurchaseItem::class); }
    public function payments(): HasMany   { return $this->hasMany(PurchasePayment::class); }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function branch(): BelongsTo   { return $this->belongsTo(Branch::class); }
}
