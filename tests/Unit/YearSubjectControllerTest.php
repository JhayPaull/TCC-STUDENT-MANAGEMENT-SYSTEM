<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\YearSubject;
use App\Models\Department;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;

class YearSubjectControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_check_if_subject_limit_is_reached()
    {
        // Create a department
        $department = Department::factory()->create();
        
        // Create 15 subjects
        $subjects = Subject::factory()->count(15)->create([
            'department_id' => $department->id
        ]);
        
        // Create 15 year subjects for the same department and year level
        for ($i = 0; $i < 15; $i++) {
            YearSubject::create([
                'department_id' => $department->id,
                'subject_id' => $subjects[$i]->id,
                'year_level' => 1,
                'academic_year' => '2025-2026'
            ]);
        }
        
        // Check if limit is reached
        $this->assertTrue(YearSubject::hasReachedLimit($department->id, 1));
        
        // Create another department
        $department2 = Department::factory()->create();
        
        // Check if limit is reached for the new department (should be false)
        $this->assertFalse(YearSubject::hasReachedLimit($department2->id, 1));
    }
    
    /** @test */
    public function it_can_get_count_of_subjects_for_department_and_year()
    {
        // Create a department
        $department = Department::factory()->create();
        
        // Create 5 subjects
        $subjects = Subject::factory()->count(5)->create([
            'department_id' => $department->id
        ]);
        
        // Create 5 year subjects for the same department and year level
        for ($i = 0; $i < 5; $i++) {
            YearSubject::create([
                'department_id' => $department->id,
                'subject_id' => $subjects[$i]->id,
                'year_level' => 1,
                'academic_year' => '2025-2026'
            ]);
        }
        
        // Check count
        $this->assertEquals(5, YearSubject::getCountForDepartmentAndYear($department->id, 1));
    }
}