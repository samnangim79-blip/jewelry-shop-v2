<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_return_id','sale_item_id','inventory_item_id',
        'return_amount','condition_after_return','note',
    ];

    public function return(): BelongsTo { return $this->belongsTo(SaleReturn::class, 'sale_return_id'); }
}
