<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','customer_id','sale_no','sale_date','sale_type',
        'subtotal','discount','tax','making_charge_total','stone_charge_total',
        'grand_total','paid_amount','due_amount','change_amount',
        'payment_status','sale_status','note','created_by',
    ];

    protected $casts = ['sale_date' => 'datetime'];

    public function items(): HasMany      { return $this->hasMany(SaleItem::class); }
    public function payments(): HasMany   { return $this->hasMany(SalePayment::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function branch(): BelongsTo   { return $this->belongsTo(Branch::class); }
}
