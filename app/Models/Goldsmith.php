<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Goldsmith extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    public const SKILLS = ['making','repair','polishing','stone_setting'];

    protected $fillable = [
        'company_id','name','phone','address','skill_type','commission_rate','status',
    ];
}
