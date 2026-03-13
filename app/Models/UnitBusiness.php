<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitBusiness extends Model
{
    //

        public function company()
        {
            return $this->belongsTo(Company::class);
        }
}
