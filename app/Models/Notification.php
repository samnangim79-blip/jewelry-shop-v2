<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id','branch_id','title','message','notification_type',
        'target_type','send_at','status',
    ];

    protected $casts = ['send_at' => 'datetime'];

    public function recipients(): HasMany { return $this->hasMany(NotificationRecipient::class); }
    public function branch(): BelongsTo   { return $this->belongsTo(Branch::class); }
}
