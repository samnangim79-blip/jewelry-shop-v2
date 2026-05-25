<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomOrderPayment extends Model
{
    use HasFactory;
    protected $fillable = ['custom_order_id','payment_date','method','amount','reference_no','received_by'];
    protected $casts = ['payment_date' => 'date'];
}
