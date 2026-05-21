<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RepairOrder extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','customer_id','goldsmith_id','inventory_item_id',
        'repair_no','item_description','received_date','expected_return_date','actual_return_date',
        'estimated_cost','final_cost','paid_amount','due_amount',
        'repair_status','payment_status','note',
    ];

    protected $casts = [
        'received_date'        => 'date',
        'expected_return_date' => 'date',
        'actual_return_date'   => 'date',
    ];

    public function payments(): HasMany    { return $this->hasMany(RepairPayment::class); }
    public function customer(): BelongsTo  { return $this->belongsTo(Customer::class); }
    public function goldsmith(): BelongsTo { return $this->belongsTo(Goldsmith::class); }
}
