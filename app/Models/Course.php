<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'department_id',
        'description',
        'duration_years',
        'total_units',
    ];

    /**
     * Get the department that owns the course.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the subjects that belong to this course.
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    /**
     * Get students enrolled in this course.
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the total number of students enrolled in this course.
     */
    public function getEnrolledStudentsCountAttribute()
    {
        return $this->students()->count();
    }

    /**
     * Get the total number of subjects in this course.
     */
    public function getSubjectsCountAttribute()
    {
        return $this->subjects()->count();
    }
}