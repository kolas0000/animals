<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestShelter extends Model
{
   protected $fillable = ['user_id', 'animal_id', 'meeting_date', 'status_id'];

   public function status()
{
    return $this->belongsTo(Status::class);
}

public function animal()
{
    return $this->belongsTo(Animal::class, 'animal_id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function review()
{
    return $this->hasOne(Review::class, 'RequestShelter_id');
}
}
