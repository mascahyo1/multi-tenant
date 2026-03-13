<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeMutation extends Model
{
    //

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function fromUnitBusiness()
    {
        return $this->belongsTo(UnitBusiness::class, 'from_unit_business_id');
    }

    public function toUnitBusiness()
    {
        return $this->belongsTo(UnitBusiness::class, 'to_unit_business_id');
    }
}
