<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_account_id','transaction_date','transaction_type',
        'source_type','source_id','amount','note','created_by',
    ];

    protected $casts = ['transaction_date' => 'datetime'];

    public function account(): BelongsTo { return $this->belongsTo(CashAccount::class, 'cash_account_id'); }
}
