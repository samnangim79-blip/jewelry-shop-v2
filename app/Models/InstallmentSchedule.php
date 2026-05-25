<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstallmentSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'installment_plan_id','installment_no','due_date',
        'amount_due','amount_paid','paid_date','status',
    ];

    protected $casts = [
        'due_date'  => 'date',
        'paid_date' => 'date',
    ];

    public function plan(): BelongsTo { return $this->belongsTo(InstallmentPlan::class, 'installment_plan_id'); }
}
