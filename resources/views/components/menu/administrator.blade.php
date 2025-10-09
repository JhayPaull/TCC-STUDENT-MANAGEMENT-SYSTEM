<!-- MANAGE SYSTEM -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">SYSTEM ADMINISTRATION</span>
</li>
<li class="slide">
    <a href="{{ route('user-management.index') }}" class="side-menu__item {{ request()->routeIs('user-management.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-people-fill" style="color: #dc2626;"></i>
        <span class="side-menu__label">All Users Management</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('registrar-management.index') }}" class="side-menu__item {{ request()->routeIs('registrar-management.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-gear" style="color: #dc2626;"></i>
        <span class="side-menu__label">Manage Registrars</span>
    </a>
</li>

<!-- MANAGE REGISTRAR FUNCTIONS -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">REGISTRAR FUNCTIONS</span>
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

<!-- SYSTEM REPORTS -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">SYSTEM REPORTS</span>
</li>
<li class="slide">
    <a href="{{ route('grades.index') }}" class="side-menu__item {{ request()->routeIs('grades.index') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-bar-chart" style="color: #8b5cf6;"></i>
        <span class="side-menu__label">Grade Reports</span>
    </a>
</li>
<li class="slide">
    <a href="#" class="side-menu__item">
        <i class="w-6 h-4 side-menu__icon bi bi-graph-up" style="color: #8b5cf6;"></i>
        <span class="side-menu__label">System Analytics</span>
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
    <form method="POST" action="{{ route('custom.logout') }}" x-data style="margin: 0;">
        @csrf
        <a href="{{ route('custom.logout') }}" 
           @click.prevent="$root.submit();" 
           class="side-menu__item logout-button">
            <i class="w-6 h-4 side-menu__icon bi bi-box-arrow-right" style="color: #ef4444;"></i>
            <span class="side-menu__label">Log Out</span>
        </a>
    </form>
</li>