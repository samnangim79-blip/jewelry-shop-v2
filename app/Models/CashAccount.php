<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashAccount extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    public const TYPES = ['cash','bank','mobile_wallet'];

    protected $fillable = [
        'company_id','branch_id','name','account_type','currency','opening_balance','status',
    ];

    public function branch(): BelongsTo       { return $this->belongsTo(Branch::class); }
    public function transactions(): HasMany   { return $this->hasMany(CashTransaction::class); }
}
