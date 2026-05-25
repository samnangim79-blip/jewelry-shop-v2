<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'repair_order_id','payment_date','method','amount','reference_no','received_by',
    ];

    protected $casts = ['payment_date' => 'date'];

    public function order(): BelongsTo { return $this->belongsTo(RepairOrder::class, 'repair_order_id'); }
}
