<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitBusinessPic extends Model
{
    //

    public function unitBusiness()
    {
        return $this->belongsTo(UnitBusiness::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
