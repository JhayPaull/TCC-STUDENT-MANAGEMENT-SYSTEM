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
}