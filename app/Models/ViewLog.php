<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewLog extends Model
{
    protected $fillable = [
        'resource_type',
        'resource_id',
        'user_id',
        'ip_address',
        'ip_address',
        'view_at',
    ];
}
