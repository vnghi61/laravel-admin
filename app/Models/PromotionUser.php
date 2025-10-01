<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionUser extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }


}
