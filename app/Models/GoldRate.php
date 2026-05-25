<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoldRate extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','metal_type_id','purity_id',
        'rate_date','buy_rate_per_gram','sell_rate_per_gram','currency','status',
    ];

    protected $casts = ['rate_date' => 'date'];

    public function metalType(): BelongsTo { return $this->belongsTo(MetalType::class); }
    public function purity(): BelongsTo    { return $this->belongsTo(Purity::class); }
    public function branch(): BelongsTo    { return $this->belongsTo(Branch::class); }
}
