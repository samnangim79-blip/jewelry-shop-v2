<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchasePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id','supplier_id','payment_date','method','amount',
        'reference_no','note','paid_by',
    ];

    protected $casts = ['payment_date' => 'date'];

    public function purchase(): BelongsTo { return $this->belongsTo(Purchase::class); }
}
