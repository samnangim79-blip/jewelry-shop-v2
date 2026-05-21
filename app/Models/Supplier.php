<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    public const TYPES = ['gold','diamond','gemstone','packaging','other'];

    protected $fillable = [
        'company_id','supplier_code','name','phone','email','address',
        'supplier_type','opening_balance','credit_limit','status',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:4',
        'credit_limit' => 'decimal:4',
    ];
}
