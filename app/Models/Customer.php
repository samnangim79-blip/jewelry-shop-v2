<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    public const TYPES = ['walk_in','regular','vip','wholesale'];

    protected $fillable = [
        'company_id','customer_code','name','phone','email','gender','dob',
        'address','customer_type','opening_balance','credit_limit','status',
    ];

    protected $casts = [
        'dob' => 'date',
        'opening_balance' => 'decimal:4',
        'credit_limit' => 'decimal:4',
    ];
}
