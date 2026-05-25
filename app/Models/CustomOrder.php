<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomOrder extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','customer_id','goldsmith_id',
        'order_no','jewelry_type','design_description',
        'metal_type_id','purity_id',
        'estimated_weight','estimated_price','deposit_amount','final_price',
        'order_date','due_date','status','note',
    ];

    protected $casts = [
        'order_date' => 'date',
        'due_date'   => 'date',
    ];

    public function payments(): HasMany    { return $this->hasMany(CustomOrderPayment::class); }
    public function attachments(): HasMany { return $this->hasMany(CustomOrderAttachment::class); }
    public function customer(): BelongsTo  { return $this->belongsTo(Customer::class); }
    public function goldsmith(): BelongsTo { return $this->belongsTo(Goldsmith::class); }
}
