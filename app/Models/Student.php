<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'id',
        'name',
        'gender',
        'dob',
        'age',
        'student_id',
        'department_id',
        'course_id',
        'section_id',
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
}
