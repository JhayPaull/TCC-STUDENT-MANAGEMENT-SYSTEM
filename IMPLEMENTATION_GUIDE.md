# Student Management System - Auto ID & Password Generation

## Overview
This system implements automatic ID and password generation for students and faculty, with role-based access control as requested.

## Features Implemented

### 1. Role-Based Access Control
- **Administrator**: Can solely create Registrars
- **Administrator & Registrar**: Can create Students and Faculty/Instructors
- **Students & Faculty**: Can change their passwords after first login

### 2. Auto-Generated ID System
- **Format**: 8-digit number (YYYY0001, YYYY0002, etc.)
- **Structure**: 
  - 1st-4th digits: Current year
  - 5th-8th digits: Sequential number for that year and role type
- **Examples**: 
  - Student: 20250001, 20250002, 20250003...
  - Faculty: 20250001, 20250002, 20250003...

### 3. Auto-Generated Password System
- **Random Password Generation**: Secure, memorable passwords
- **Only Registrar/Admin Can See**: Initial passwords are displayed only to the creator
- **User Can Change**: Students and faculty can update passwords after first login
- **Storage**: Original passwords stored for reference (registrar access only)

## How to Use

### For Administrators:
1. Login to the system
2. Navigate to "Manage Registrars" to create new registrar accounts
3. Use "Create Users" dashboard to create students and faculty
4. View generated credentials and share securely with users

### For Registrars:
1. Login to the system
2. Use "Create Users" dashboard to create students and faculty
3. View generated credentials and share securely with users
4. Access user management functions

### For Students/Faculty:
1. Login with provided credentials
2. Change password in profile settings after first login

## Technical Implementation

### Database Changes:
- Added `generated_id` and `original_password` fields to users table
- Added `student_id` field to students table
- Added `faculty_id` and `email` fields to faculties table
- Created `id_counters` table for sequential ID generation

### Services:
- `IdGenerationService`: Handles automatic ID generation
- `PasswordGenerationService`: Creates secure, memorable passwords

### Middleware:
- `AdminOnlyMiddleware`: Restricts registrar creation to administrators
- `AdminOrRegistrarMiddleware`: Allows user creation for admin/registrar roles

### Routes:
- `/user-creation-dashboard`: Main interface for creating users
- `/registrar-management/*`: Administrator-only registrar management
- Middleware protection on sensitive routes

## Access URLs:
- Main Dashboard: http://127.0.0.1:8000/dashboard
- User Creation: http://127.0.0.1:8000/user-creation-dashboard
- Registrar Management: http://127.0.0.1:8000/registrar-management (Admin only)

## Test Credentials:
- **Administrator**: admin@tcc.edu / admin123
- **Registrar**: registrar1@tcc.edu / registrar123

## Security Features:
- Role-based middleware protection
- Unique constraint validation
- Password hashing
- Email uniqueness enforcement
- Generated password blur/show functionality

## Notes:
- All generated IDs are unique across the system
- Passwords follow a memorable format for easier communication
- System prevents duplicate email addresses
- Role restrictions are enforced at middleware level
- Generated credentials are displayed with copy-to-clipboard functionality