<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'subject_code',
        'subject_title',
        'subject_description',
        'subject_lab_unit',
        'subject_lec_unit',
        'subject_total_unit',
        'department_id',
        'course_id',
        'instructor_id'
    ];  

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Faculty::class, 'instructor_id');
    }
    
    /**
     * Get the attendance records for the subject.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}