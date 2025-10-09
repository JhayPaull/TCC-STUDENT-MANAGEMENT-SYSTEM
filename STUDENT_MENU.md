# Student Menu Structure

This document explains the student menu structure and functionality in the Student Management System.

## Menu Structure

The student menu is organized into logical sections:

### Dashboard
- **Dashboard** - Main student dashboard with statistics and quick access

### MANAGE MODULES
- **My Subjects** - View enrolled subjects and grades
- **My Attendance** - View personal attendance records
- **Course History** - View completed courses and academic history

### COMPONENTS
- **Complaint** - Submit and manage complaints
- **Community** - Access community forums and discussions

### ACCOUNT
- **Profile Settings** - Update personal profile and account settings
- **Log Out** - Securely log out of the system

## Route Mapping

Each menu item corresponds to a specific route:

| Menu Item | Route Name | Controller Method | URL |
|-----------|------------|-------------------|-----|
| Dashboard | `dashboard` | Dashboard closure | `/dashboard` |
| My Subjects | `student.subjects` | `StudentController@mySubjects` | `/student/subjects` |
| My Attendance | `student.attendance` | `StudentController@attendance` | `/student/attendance` |
| Course History | `student.course-history` | `StudentController@courseHistory` | `/student/course-history` |
| Complaint | `student.complaints` | `StudentController@complaints` | `/student/complaints` |
| Community | `student.community` | `StudentController@community` | `/student/community` |
| Profile Settings | `profile.show` | `UserProfileController@show` | `/user/profile` |
| Log Out | `logout` | Built-in Laravel Jetstream | `/logout` |

## Implementation Details

### Menu Component
The student menu is defined in `resources/views/components/menu/student.blade.php` and is included in the main sidebar via `resources/views/components/nav-sidemenu.blade.php`.

### Active State Detection
Each menu item uses `request()->routeIs()` to detect if it's the active page and applies appropriate styling.

### Controller Implementation
All student-specific functionality is implemented in `app/Http/Controllers/StudentController.php` with dedicated methods for each feature.

### Views
Each menu item has a corresponding view in `resources/views/modules/student/` directory:
- `subjects.blade.php` - My Subjects page
- `attendance.blade.php` - My Attendance page
- `course-history.blade.php` - Course History page
- `complaints.blade.php` - Complaint page
- `community.blade.php` - Community page

## Testing

The menu functionality can be tested using:
```bash
php artisan test:student-menu-routes
php artisan test:student-menu-pages
```

These commands verify that all routes exist and that all pages can be rendered without errors.

## Customization

To add new menu items:
1. Add the route in `routes/web.php` under the student prefix
2. Implement the controller method in `StudentController`
3. Create the view in `resources/views/modules/student/`
4. Add the menu item to `resources/views/components/menu/student.blade.php`

## Security

All student menu routes are protected by authentication middleware and are only accessible to users with the "Student" role.