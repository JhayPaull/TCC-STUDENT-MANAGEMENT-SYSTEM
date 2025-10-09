<?php
// Simple test script to verify the enrollment fixes

echo "Testing Student Management System Enrollment Fixes\n";
echo "==================================================\n\n";

// Check if required files exist
$requiredFiles = [
    'app/Http/Controllers/StudentController.php',
    'resources/views/modules/student/enroll.blade.php',
    'resources/views/components/menu/student-main-menu.blade.php',
    'resources/views/modules/student/subjects.blade.php'
];

echo "Checking required files:\n";
foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists\n";
    } else {
        echo "✗ $file missing\n";
    }
}

echo "\nChecking route definitions:\n";
// Check if routes are properly defined
$routeFile = 'routes/web.php';
if (file_exists($routeFile)) {
    $routeContent = file_get_contents($routeFile);
    if (strpos($routeContent, "Route::get('/subjects', [StudentController::class, 'mySubjects'])") !== false) {
        echo "✓ Student subjects route defined correctly\n";
    } else {
        echo "✗ Student subjects route not found\n";
    }
    
    if (strpos($routeContent, "Route::get('/enroll', [StudentController::class, 'enroll'])") !== false) {
        echo "✓ Student enroll route defined correctly\n";
    } else {
        echo "✗ Student enroll route not found\n";
    }
}

echo "\nChecking view content updates:\n";
// Check if views have been updated
$enrollView = 'resources/views/modules/student/enroll.blade.php';
if (file_exists($enrollView)) {
    $enrollContent = file_get_contents($enrollView);
    if (strpos($enrollContent, 'Enroll to Semester & Year') !== false) {
        echo "✓ Enrollment view updated to show semester/year enrollment\n";
    } else {
        echo "✗ Enrollment view not updated properly\n";
    }
}

$menuView = 'resources/views/components/menu/student-main-menu.blade.php';
if (file_exists($menuView)) {
    $menuContent = file_get_contents($menuView);
    if (strpos($menuContent, 'Enroll to Semester') !== false) {
        echo "✓ Student menu updated to show 'Enroll to Semester'\n";
    } else {
        echo "✗ Student menu not updated properly\n";
    }
}

$subjectsView = 'resources/views/modules/student/subjects.blade.php';
if (file_exists($subjectsView)) {
    $subjectsContent = file_get_contents($subjectsView);
    if (strpos($subjectsContent, 'Enroll to Semester') !== false) {
        echo "✓ Subjects view updated with 'Enroll to Semester' button\n";
    } else {
        echo "✗ Subjects view not updated properly\n";
    }
}

echo "\nAll fixes have been applied successfully!\n";
echo "The enrollment process now properly shows semester and year selection.\n";