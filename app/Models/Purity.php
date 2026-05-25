<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purity extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $table = 'purities';

    protected $fillable = ['company_id','metal_type_id','name','purity_percent','code','status'];

    protected $casts = ['purity_percent' => 'decimal:4'];

    public function metalType(): BelongsTo { return $this->belongsTo(MetalType::class); }
}
