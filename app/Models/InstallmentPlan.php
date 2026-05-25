<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstallmentPlan extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','customer_id','sale_id','plan_no',
        'total_amount','down_payment','remaining_amount','number_of_installments',
        'start_date','status',
    ];

    protected $casts = ['start_date' => 'date'];

    public function schedules(): HasMany  { return $this->hasMany(InstallmentSchedule::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function sale(): BelongsTo     { return $this->belongsTo(Sale::class); }
}
