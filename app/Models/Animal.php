<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $fillable = [
        'name',
        'type',
        'age',
        'desc',
        'status_id',
        'shelter_id',
        'photo',
    ];

    public function shelterRequests()
{
    return $this->hasMany(RequestShelter::class, 'animal_id');
}

   public function shelter() {
    return $this->belongsTo(Shelter::class, 'shelter_id');
   }

   public function statusAnimal() {
    return $this->belongsTo(StatusAnimal::class, 'status_id');
   }
}
