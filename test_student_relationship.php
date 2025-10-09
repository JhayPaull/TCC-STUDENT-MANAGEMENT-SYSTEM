<?php
require_once 'vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

// Create a service container
$container = new Container();

// Create a database capsule
$capsule = new Capsule($container);
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => 'localhost',
    'database'  => 'student_management',
    'username'  => 'root',
    'password'  => '',
    'charset'   => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
]);

$capsule->setEventDispatcher(new Dispatcher($container));
$capsule->setAsGlobal();
$capsule->bootEloquent();

// Test the relationship
$user = App\Models\User::where('role', 'Student')->first();
if ($user) {
    echo "User: " . $user->name . " (ID: " . $user->id . ", Generated ID: " . ($user->generated_id ?? 'null') . ")\n";
    
    $student = $user->student;
    if ($student) {
        echo "Student relationship: Found (ID: " . $student->id . ", Student ID: " . $student->student_id . ")\n";
    } else {
        echo "Student relationship: Not found\n";
        
        // Try to find student by generated_id
        if ($user->generated_id) {
            $studentByGeneratedId = App\Models\Student::where('student_id', $user->generated_id)->first();
            if ($studentByGeneratedId) {
                echo "Student by generated_id: Found (ID: " . $studentByGeneratedId->id . ", Student ID: " . $studentByGeneratedId->student_id . ")\n";
            } else {
                echo "Student by generated_id: Not found\n";
            }
        }
    }
} else {
    echo "No student user found\n";
}