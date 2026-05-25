<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomOrderAttachment extends Model
{
    use HasFactory;
    protected $fillable = ['custom_order_id','file_path','file_type','note'];
}
