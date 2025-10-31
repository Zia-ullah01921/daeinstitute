<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
       'year','roll_no','name','father_name','reg_no','session','diploma',
        'conduct_at','photo','total_obt','total_marks','percentage','grade','issue_date'
    ];

    public function subjects() {
        return $this->hasMany(Subject::class);
    }
}

class Subject extends Model {
    protected $fillable = ['student_id','name','max','obtained'];

    public function student() {
        return $this->belongsTo(Student::class);
    }
}
