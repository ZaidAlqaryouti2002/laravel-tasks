<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public function Course(){
        return $this->belongsTo(Course::class);
    }

    public function Profile(){
        return $this->hasOne(Profile::class);
    }
}
