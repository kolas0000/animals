<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelter extends Model
{
    protected $fillable = [
        'name',
        'address',
        'desc',
        'owner_id',
    ];

    public function animals () {
        return $this->hasMany(Animal::class, 'shelter_id');
    }

    public function owner () {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
