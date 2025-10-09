<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'id',
        'name',
        'gender',
        'email',
        'dob',
        'age',
        'student_id',
        'department_id',
        'course_id',
        'section_id',
        'year_level'
    ];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the user record associated with the student.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'student_id', 'generated_id');
    }
    
    /**
     * Get the attendance records for the student.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}