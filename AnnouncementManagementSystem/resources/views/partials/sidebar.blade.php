<aside class="sidebar bg-white border-end d-flex flex-column" id="sidebarNav">
    <!-- Brand Header -->
    <div class="sidebar-header p-3 border-bottom d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none text-dark gap-2">
            <div class="brand-icon-box">
                <i class="bi bi-megaphone-fill text-white"></i>
            </div>
            <div>
                <span class="fs-5 fw-bold tracking-tight text-primary">Announcements</span>
                <span class="d-block text-muted small fw-medium" style="font-size: 0.72rem; margin-top: -3px;">Smart Classroom System</span>
            </div>
        </a>
        <button class="btn btn-sm btn-light d-lg-none" id="closeSidebarBtn">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- User Role Badge Preview -->
    <div class="px-3 py-2 bg-light-subtle border-bottom d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar-circle">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate small" style="max-width: 130px;">{{ Auth::user()->name }}</div>
                <span class="badge {{ Auth::user()->isTeacher() ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-success-subtle text-success border border-success-subtle' }} text-capitalize" style="font-size: 0.68rem;">
                    <i class="bi {{ Auth::user()->isTeacher() ? 'bi-person-workspace' : 'bi-mortarboard' }} me-1"></i>{{ Auth::user()->role }}
                </span>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="sidebar-body flex-grow-1 p-3 overflow-y-auto">
        <div class="text-uppercase text-muted fw-bold px-2 mb-2" style="font-size: 0.68rem; letter-spacing: 0.08em;">Main Navigation</div>
        <ul class="nav nav-pills flex-column gap-1 mb-4">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') || request()->routeIs('*.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('classrooms.index') }}" class="nav-link {{ request()->routeIs('classrooms.*') && !request()->routeIs('classrooms.joinForm') && !request()->routeIs('classrooms.create') ? 'active' : '' }}">
                    <i class="bi bi-easel2-fill me-2"></i> Classrooms
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('announcements.index') }}" class="nav-link {{ request()->routeIs('announcements.index') || (request()->routeIs('announcements.show') && !request()->has('from_class')) ? 'active' : '' }}">
                    <i class="bi bi-bell-fill me-2"></i> Announcements
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('calendar.index') }}" class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event-fill me-2"></i> Deadlines Calendar
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-inbox-fill me-2"></i> Notifications
                    </div>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="badge bg-danger rounded-pill">{{ Auth::user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
            </li>
        </ul>

        @if(Auth::user()->isTeacher())
            <!-- Teacher Quick Actions -->
            <div class="text-uppercase text-muted fw-bold px-2 mb-2" style="font-size: 0.68rem; letter-spacing: 0.08em;">Teacher Actions</div>
            <ul class="nav nav-pills flex-column gap-1 mb-4">
                <li class="nav-item">
                    <a href="{{ route('announcements.create') }}" class="nav-link {{ request()->routeIs('announcements.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle-fill me-2 text-primary"></i> Create Announcement
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('classrooms.create') }}" class="nav-link {{ request()->routeIs('classrooms.create') ? 'active' : '' }}">
                        <i class="bi bi-building-add me-2 text-primary"></i> New Classroom
                    </a>
                </li>
            </ul>
        @else
            <!-- Student Quick Actions -->
            <div class="text-uppercase text-muted fw-bold px-2 mb-2" style="font-size: 0.68rem; letter-spacing: 0.08em;">Student Actions</div>
            <ul class="nav nav-pills flex-column gap-1 mb-4">
                <li class="nav-item">
                    <a href="{{ route('classrooms.joinForm') }}" class="nav-link {{ request()->routeIs('classrooms.joinForm') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-right me-2 text-success"></i> Join with Code
                    </a>
                </li>
            </ul>
        @endif
    </div>

    <!-- Footer Logout -->
    <div class="sidebar-footer p-3 border-top bg-light-subtle">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 btn-sm rounded-3 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </button>
        </form>
    </div>
</aside>
