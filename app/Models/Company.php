<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name','code','owner_name','phone','email','website',
        'address','logo','tax_no','currency','status',
    ];

    public function branches(): HasMany { return $this->hasMany(Branch::class); }
    public function users(): HasMany    { return $this->hasMany(User::class); }
}
