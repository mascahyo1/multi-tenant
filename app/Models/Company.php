<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function companyUsers()
    {
        return $this->hasMany(CompanyUser::class);
    }

    public function parentCompany()
    {
        return $this->belongsTo(Company::class, 'parent_id');
    }

    public function childCompanies()
    {
        return $this->hasMany(Company::class, 'parent_id');
    }

}
