<?php

namespace App\Services;

use App\Models\IdCounter;
use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;

class IdGenerationService
{
    /**
     * Generate an 8-digit ID for student or faculty
     * Format: YYYY0001, YYYY0002, etc.
     * 
     * @param string $type Either 'student' or 'faculty'
     * @return string
     */
    public static function generateId($type)
    {
        $currentYear = date('Y');
        
        // Get the next counter for this year and type
        $counter = IdCounter::getNextCounter($currentYear, $type);
        
        // Format as 8-digit ID: YYYY + 4-digit counter (padded with zeros)
        return $currentYear . str_pad($counter, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Check if an ID already exists in the system
     * 
     * @param string $id
     * @return bool
     */
    public static function idExists($id)
    {
        // Check in users table
        $userExists = User::where('generated_id', $id)->exists();
        
        // Check in students table
        $studentExists = Student::where('student_id', $id)->exists();
        
        // Check in faculties table
        $facultyExists = Faculty::where('faculty_id', $id)->exists();
        
        return $userExists || $studentExists || $facultyExists;
    }
    
    /**
     * Generate a unique ID, retrying if collision occurs
     * 
     * @param string $type
     * @return string
     */
    public static function generateUniqueId($type)
    {
        do {
            $id = self::generateId($type);
        } while (self::idExists($id));
        
        return $id;
    }
}