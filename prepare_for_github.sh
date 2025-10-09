#!/bin/bash
# Script to prepare modified files for GitHub upload

echo "Preparing Student Management System files for GitHub upload..."
echo "============================================================="

# Create a directory for the updated files
mkdir -p github_upload

# Copy the modified files
echo "Copying modified files..."
cp app/Http/Controllers/StudentController.php github_upload/
cp resources/views/modules/student/enroll.blade.php github_upload/
cp resources/views/components/menu/student-main-menu.blade.php github_upload/
cp resources/views/modules/student/subjects.blade.php github_upload/

# Copy the summary files
cp CHANGES_SUMMARY.md github_upload/
cp test_enrollment_fix.php github_upload/

echo "Files copied successfully!"
echo ""
echo "Files ready for GitHub upload:"
echo "1. app/Http/Controllers/StudentController.php"
echo "2. resources/views/modules/student/enroll.blade.php"
echo "3. resources/views/components/menu/student-main-menu.blade.php"
echo "4. resources/views/modules/student/subjects.blade.php"
echo "5. CHANGES_SUMMARY.md"
echo "6. test_enrollment_fix.php"
echo ""
echo "To upload to GitHub:"
echo "1. Navigate to your repository"
echo "2. Replace the existing files with these updated versions"
echo "3. Commit and push the changes"