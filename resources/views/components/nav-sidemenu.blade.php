<aside class="app-sidebar desktop-response" id="sidebar">
    <div class="main-sidebar-header p-0 !pt-0 !pb-0">
        <a href="{{ route('dashboard') }}" class="header-logo">
            <img src="/assets/images/logo.png" alt="logo" class="desktop-logo" style="width: 190px; height: auto;">
            <img src="/assets/images/tcc.png" alt="logo" class="toggle-logo" style="width: 190px; height: auto;">
        </a>
    </div>
    <div class="main-sidebar shadow-none" id="sidebar-scroll">
        <nav class="main-menu-container nav nav-pills flex-col sub-open">
            <div class="slide-left" id="slide-left">
                <svg xlmns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24"
                    viewbox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 1215.707 5.707 1.414-1.414L10.414 1214.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <li class="slide__category">
                    <span class="category-name">MENU</span>
                </li>
                <li class="slide">
                    <a href="{{ route('dashboard') }}" class="side-menu__item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="w-6 h-4 side-menu__icon bi bi-grid"></i>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>
                
                <!-- Student Menu -->
                @php
                    $role = Auth::user()->role ?? 'Registrar';
                @endphp
                
                @if($role === 'Student')
                    @include('components.menu.student')
                @else
                    @if($role === 'Administrator')
                        <!-- Administrator Menu -->
                        @include('components.menu.administrator')
                    @elseif($role === 'Registrar')
                        <!-- Registrar Menu -->
                        @include('components.menu.registrar')
                    @elseif($role === 'Faculty')
                        <!-- Faculty/Instructor Menu -->
                        @include('components.menu.faculty')
                    @else
                        <!-- Default Registrar Menu -->
                        @include('components.menu.registrar')
                    @endif
                @endif
            </ul>
            <div class="slide-right" id="slide-right"><svg xlmns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 121-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>
        </nav>
    </div>
</aside>