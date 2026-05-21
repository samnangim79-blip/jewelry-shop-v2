<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'system_settings';

    protected $fillable = [
        'company_id','branch_id','setting_key','setting_value','setting_type','group_name','status',
    ];
}
