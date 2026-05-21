<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','name','code','phone','email','address',
        'manager_id','is_main','status',
    ];

    protected $casts = [
        'is_main' => 'boolean',
    ];

    public function company(): BelongsTo  { return $this->belongsTo(Company::class); }
    public function manager(): BelongsTo  { return $this->belongsTo(User::class, 'manager_id'); }
    public function warehouses(): HasMany { return $this->hasMany(Warehouse::class); }
    public function users(): HasMany      { return $this->hasMany(User::class); }
}
