<!-- MANAGE REGISTRAR -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">MANAGE REGISTRAR</span>
</li>
<li class="slide">
    <a href="{{ route('registrar.user-creation-dashboard') }}" class="side-menu__item {{ request()->routeIs('registrar.user-creation-dashboard') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-plus-fill" style="color: #10b981;"></i>
        <span class="side-menu__label">Create Users</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('enrollment.index') }}" class="side-menu__item {{ request()->routeIs('enrollment.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-plus" style="color: #6366f1;"></i>
        <span class="side-menu__label">Enrollment Process</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('user-management.index') }}" class="side-menu__item {{ request()->routeIs('user-management.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-pencil-square" style="color: #6366f1;"></i>
        <span class="side-menu__label">User Management</span>
    </a>
</li>

<!-- MANAGE ENTITIES -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">MANAGE ENTITIES</span>
</li>
<li class="slide">
    <a href="{{ route('year-subjects.index') }}" class="side-menu__item {{ request()->routeIs('year-subjects.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-calendar" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Year Subjects</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('faculty.index') }}" class="side-menu__item {{ request()->routeIs('faculty.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-bounding-box" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Faculty</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('students.index') }}" class="side-menu__item {{ request()->routeIs('students.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-people" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Students</span>
    </a>
</li>

<!-- MANAGE MODULES -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">MANAGE MODULES</span>
</li>
<li class="slide">
    <a href="{{ route('subjects.index') }}" class="side-menu__item {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-collection" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Subjects</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('attendance.index') }}" class="side-menu__item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-calendar-check" style="color: #6366f1;"></i>
        <span class="side-menu__label">Attendance Records</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('sections.index') }}" class="side-menu__item {{ request()->routeIs('sections.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-intersect" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Sections</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('courses.index') }}" class="side-menu__item {{ request()->routeIs('courses.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-layers" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Courses</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('departments.index') }}" class="side-menu__item {{ request()->routeIs('departments.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-houses" style="color: #6366f1;"></i>
        <span class="side-menu__label">Manage Departments</span>
    </a>
</li>

<!-- ACCOUNT -->  
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">ACCOUNT</span>
</li>
<li class="slide">
    <a href="{{ route('profile.show') }}" class="side-menu__item {{ request()->routeIs('profile.show') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-gear" style="color: #6366f1;"></i>
        <span class="side-menu__label">Profile Settings</span>
    </a>
</li>
<li class="slide">
    <form method="POST" action="{{ route('logout') }}" x-data style="margin: 0;">
        @csrf
        <a href="{{ route('logout') }}" 
           @click.prevent="$root.submit();" 
           class="side-menu__item logout-button">
            <i class="w-6 h-4 side-menu__icon bi bi-box-arrow-right" style="color: #ef4444;"></i>
            <span class="side-menu__label">Log Out</span>
        </a>
    </form>
</li>