<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAdjustment extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','adjustment_no','adjustment_date',
        'reason','note','status','created_by',
    ];

    protected $casts = ['adjustment_date' => 'date'];

    public function items(): HasMany    { return $this->hasMany(StockAdjustmentItem::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
}
