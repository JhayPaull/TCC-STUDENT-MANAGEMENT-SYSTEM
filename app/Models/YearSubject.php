<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YearSubject extends Model
{
    protected $fillable = [
        'department_id',
        'subject_id',
        'year_level',
        'academic_year'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Check if the maximum number of subjects (15) has been reached for a department and year level
     */
    public static function hasReachedLimit($departmentId, $yearLevel)
    {
        $count = self::where('department_id', $departmentId)
                    ->where('year_level', $yearLevel)
                    ->count();
        
        return $count >= 15;
    }

    /**
     * Get the count of subjects for a department and year level
     */
    public static function getCountForDepartmentAndYear($departmentId, $yearLevel)
    {
        return self::where('department_id', $departmentId)
                  ->where('year_level', $yearLevel)
                  ->count();
    }
}