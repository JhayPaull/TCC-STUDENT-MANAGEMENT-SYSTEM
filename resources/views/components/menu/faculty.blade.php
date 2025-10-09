<!-- MANAGE MODULES -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">MANAGE MODULES</span>
</li>
<li class="slide">
    <a href="{{ route('instructor.assigned-subjects') }}" class="side-menu__item {{ request()->routeIs('instructor.assigned-subjects') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-folder2-open" style="color: #5D66F7;"></i>
        <span class="side-menu__label">Assigned Subjects</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('attendance.index') }}" class="side-menu__item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-calendar-check" style="color: #5D66F7;"></i>
        <span class="side-menu__label">Attendance Records</span>
    </a>
</li>

<!-- COMPONENTS -->
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">COMPONENTS</span>
</li>
<li class="slide">
    <a href="{{ route('instructor.archived') }}" class="side-menu__item {{ request()->routeIs('instructor.archived') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-archive" style="color: #5D66F7;"></i>
        <span class="side-menu__label">Archived</span>
    </a>
</li>
<li class="slide">
    <a href="{{ route('instructor.trash') }}" class="side-menu__item {{ request()->routeIs('instructor.trash') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-trash" style="color: #5D66F7;"></i>
        <span class="side-menu__label">Trash Bin</span>
    </a>
</li>

<!-- ACCOUNT -->  
<li class="slide__category" style="color: #6b7280 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 20px;">
    <span class="category-name">ACCOUNT</span>
</li>
<li class="slide">
    <a href="{{ route('profile.show') }}" class="side-menu__item {{ request()->routeIs('profile.show') ? 'active' : '' }}">
        <i class="w-6 h-4 side-menu__icon bi bi-person-gear" style="color: #5D66F7;"></i>
        <span class="side-menu__label">Profile Settings</span>
    </a>
</li>
<li class="slide">
    <form method="POST" action="{{ route('instructor.logout') }}" x-data style="margin: 0;">
        @csrf
        <a href="{{ route('instructor.logout') }}" 
           @click.prevent="$root.submit();" 
           class="side-menu__item logout-button">
            <i class="w-6 h-4 side-menu__icon bi bi-box-arrow-right" style="color: #ef4444;"></i>
            <span class="side-menu__label">Log Out</span>
        </a>
    </form>
</li>