<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{    
    protected $fillable = ['user_id', 'RequestShelter_id', 'desc', 'grade'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function requestShelter()
    {
        return $this->belongsTo(RequestShelter::class, 'RequestShelter_id');
    }
}
