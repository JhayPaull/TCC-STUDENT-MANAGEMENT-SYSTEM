<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department_id',
        'year_level',
        'capacity',
        'description',
    ];

    /**
     * Get the department that owns the section.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the students in this section.
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the current enrollment count for this section.
     */
    public function getCurrentEnrollmentAttribute()
    {
        return $this->students()->count();
    }

    /**
     * Check if the section is at capacity.
     */
    public function isAtCapacity()
    {
        return $this->current_enrollment >= $this->capacity;
    }

    /**
     * Get available spots in the section.
     */
    public function getAvailableSpotsAttribute()
    {
        return $this->capacity - $this->current_enrollment;
    }
}