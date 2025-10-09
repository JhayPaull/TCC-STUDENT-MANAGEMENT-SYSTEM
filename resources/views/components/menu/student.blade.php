<!-- MANAGE MODULES -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">MANAGE MODULES</span>
</li>
<li class="slide">
    <a href="{{ route('student.subjects') }}" class="side-menu__item {{ request()->routeIs('student.subjects') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-layers" style="color: #6366f1;"></i>
        <span class="side-menu__label">My Subjects</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('student.enroll') }}" class="side-menu__item {{ request()->routeIs('student.enroll') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-plus" style="color: #6366f1;"></i>
        <span class="side-menu__label">Enroll Subjects</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('student.attendance') }}" class="side-menu__item {{ request()->routeIs('student.attendance') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-calendar-check" style="color: #6366f1;"></i>
        <span class="side-menu__label">My Attendance</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('student.course-history') }}" class="side-menu__item {{ request()->routeIs('student.course-history') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-clock-history" style="color: #6366f1;"></i>
        <span class="side-menu__label">Course History</span>
    </a>
</li>

<!-- COMPONENTS -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">COMPONENTS</span>
</li>
<li class="slide">
    <a href="{{ route('student.complaints') }}" class="side-menu__item {{ request()->routeIs('student.complaints') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-headset" style="color: #6366f1;"></i>
        <span class="side-menu__label">Complaint</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('student.community') }}" class="side-menu__item {{ request()->routeIs('student.community') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-chat-dots" style="color: #6366f1;"></i>
        <span class="side-menu__label">Community</span>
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