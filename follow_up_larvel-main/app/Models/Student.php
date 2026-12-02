<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public function courseStudents()
    {
        return $this->hasMany(course_student::class);
    }
}
