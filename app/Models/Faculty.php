<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'name',
        'faculty_id',
        'email',
        'department_id'
    ];  

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the user record associated with the faculty.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'faculty_id', 'generated_id');
    }
}
