<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id','customer_id','payment_date','method','amount',
        'reference_no','received_by','note',
    ];

    protected $casts = ['payment_date' => 'datetime'];

    public function sale(): BelongsTo { return $this->belongsTo(Sale::class); }
}
