<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusAnimal extends Model
{
    protected $fillable = ['name'];

    public function Animal () {
        return $this -> hasMany(Animal::class, 'status_id');
    }
}
