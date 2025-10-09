# Student Management System - Menu Structure

This document explains the role-based menu structure implementation in the Student Management System.

## Overview

The system implements role-based navigation menus that provide different menu items based on the user's role:
- **Student**
- **Faculty**
- **Registrar**
- **Administrator**

## File Structure

```
resources/views/components/
├── menu/
│   ├── administrator.blade.php
│   ├── faculty.blade.php
│   ├── registrar.blade.php
│   └── student.blade.php
├── nav-sidemenu.blade.php
└── role-based-menu.blade.php
```

## Component Structure

### 1. Main Navigation Sidebar (`nav-sidemenu.blade.php`)
This is the main sidebar component that includes:
- Logo and branding
- Dashboard link (common to all roles)
- Role-based menu inclusion

### 2. Role-Based Menu Component (`role-based-menu.blade.php`)
A dynamic component that loads the appropriate menu based on user role.

### 3. Role-Specific Menu Components
Each role has its own dedicated menu component:
- `administrator.blade.php` - Full system access
- `registrar.blade.php` - Student and course management
- `faculty.blade.php` - Subject and grade management
- `student.blade.php` - Student-specific features

## Menu Organization

Each menu is organized into logical sections:

### Student Menu
1. **MANAGE MODULES**
   - My Subjects
   - My Attendance (newly added)
   - Course History

2. **COMPONENTS**
   - Complaint
   - Community

3. **ACCOUNT**
   - Profile Settings
   - Log Out

### Faculty Menu
1. **MANAGE MODULES**
   - Assigned Subjects
   - Attendance Records (newly added)

2. **COMPONENTS**
   - Archived
   - Trash Bin

3. **ACCOUNT**
   - Profile Settings
   - Log Out

### Registrar Menu
1. **MANAGE REGISTRAR**
   - Create Users
   - Enrollment Process
   - User Management

2. **MANAGE ENTITIES**
   - Manage Year Subjects
   - Manage Faculty
   - Manage Students

3. **MANAGE MODULES**
   - Manage Subjects
   - Attendance Records (newly added)
   - Manage Sections
   - Manage Courses
   - Manage Departments

4. **ACCOUNT**
   - Profile Settings
   - Log Out

### Administrator Menu
1. **SYSTEM ADMINISTRATION**
   - All Users Management
   - Manage Registrars

2. **REGISTRAR FUNCTIONS**
   - Create Users
   - Enrollment Process

3. **MANAGE ENTITIES**
   - Manage Year Subjects
   - Manage Faculty
   - Manage Students

4. **MANAGE MODULES**
   - Manage Subjects
   - Attendance Records (newly added)
   - Manage Sections
   - Manage Courses
   - Manage Departments

5. **SYSTEM REPORTS**
   - Grade Reports
   - System Analytics

6. **ACCOUNT**
   - Profile Settings
   - Log Out

## Styling

Menu styling is controlled by `resources/css/sidebar-menu.css` which provides:
- Consistent category headers
- Hover and active states
- Role-specific color coding
- Responsive design

## Adding New Menu Items

To add new menu items:

1. **Identify the appropriate role menu** file in `resources/views/components/menu/`
2. **Add the menu item** in the appropriate section
3. **Use consistent styling** with existing items
4. **Add active state detection** using `request()->routeIs()`
5. **Test across all roles** to ensure no conflicts

Example:
```html
<li class="slide">
    <a href="{{ route('new-feature.index') }}" class="side-menu__item {{ request()->routeIs('new-feature.*') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-new-feature-icon" style="color: #6366f1;"></i>
        <span class="side-menu__label">New Feature</span>
    </a>
</li>
```

## Best Practices

1. **Consistent Naming**: Use clear, descriptive labels
2. **Logical Grouping**: Group related functions together
3. **Active State**: Always implement active state detection
4. **Icons**: Use consistent iconography from Bootstrap Icons
5. **Accessibility**: Ensure proper semantic HTML structure
6. **Responsive Design**: Test on different screen sizes

## Recent Enhancements

### Attendance System Integration
All roles except students now have access to "Attendance Records" in their respective menus:
- **Faculty**: Direct access to manage attendance for their subjects
- **Registrar**: Access to all attendance records
- **Administrator**: Full attendance management capabilities

### Student Attendance Access
Students now have "My Attendance" in their "MANAGE MODULES" section for viewing personal attendance records.