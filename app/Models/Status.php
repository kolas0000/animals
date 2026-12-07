<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    public function requestShelters()
    {
       return $this->hasMany(RequestShelter::class, 'status_id');
    }

    public function roleRequests()
    {
        return $this->hasMany(RoleRequest::class, 'status_id');
    }
}
