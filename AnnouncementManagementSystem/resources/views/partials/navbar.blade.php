<header class="navbar navbar-expand bg-white border-bottom sticky-top px-3 py-2">
    <div class="d-flex align-items-center gap-2">
        <!-- Sidebar Toggle for Mobile -->
        <button class="btn btn-light d-lg-none border-0" id="toggleSidebarBtn" aria-label="Toggle navigation">
            <i class="bi bi-list fs-5"></i>
        </button>

        <!-- Current Breadcrumb / Section -->
        <div class="d-none d-sm-block">
            <span class="text-muted small">Smart Classroom & Announcement System</span>
        </div>
    </div>

    <div class="ms-auto d-flex align-items-center gap-2">
        <!-- Quick Action Button -->
        @if(Auth::user()->isTeacher())
            <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm rounded-pill d-none d-md-inline-flex align-items-center gap-1 px-3">
                <i class="bi bi-plus-lg"></i> Post Announcement
            </a>
        @else
            <a href="{{ route('classrooms.joinForm') }}" class="btn btn-success btn-sm rounded-pill d-none d-md-inline-flex align-items-center gap-1 px-3">
                <i class="bi bi-box-arrow-in-right"></i> Join Classroom
            </a>
        @endif

        <!-- Notifications Dropdown -->
        <div class="dropdown">
            <button class="btn btn-light position-relative rounded-circle p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px;">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                @php $unreadCount = Auth::user()->unreadNotifications->count(); @endphp
                @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-0 mt-2" style="width: 320px; max-width: 90vw;">
                <div class="p-3 border-bottom d-flex align-items-center justify-content-between bg-light-subtle rounded-top-4">
                    <span class="fw-bold small text-dark">Notifications ({{ $unreadCount }})</span>
                    @if($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.readAll') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none small text-primary">Mark all read</button>
                        </form>
                    @endif
                </div>
                <div class="notifications-dropdown-body overflow-y-auto" style="max-height: 300px;">
                    @forelse(Auth::user()->notifications()->take(5)->get() as $n)
                        <a href="{{ route('notifications.read', $n->id) }}" class="dropdown-item py-2 px-3 border-bottom text-wrap {{ $n->read_at ? 'opacity-75' : 'bg-light' }}">
                            <div class="d-flex align-items-start gap-2">
                                <div class="badge rounded-circle p-2 {{ $n->read_at ? 'bg-secondary' : 'bg-primary' }} text-white mt-1">
                                    <i class="bi bi-bell-fill" style="font-size: 0.75rem;"></i>
                                </div>
                                <div>
                                    <div class="small fw-semibold text-dark">{{ $n->data['title'] ?? 'Notification' }}</div>
                                    <div class="text-muted small text-truncate" style="max-width: 220px;">{{ $n->data['message'] ?? '' }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $n->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-bell-slash fs-4 d-block mb-1 text-secondary opacity-50"></i>
                            No notifications yet
                        </div>
                    @endforelse
                </div>
                <div class="p-2 border-top text-center bg-light-subtle rounded-bottom-4">
                    <a href="{{ route('notifications.index') }}" class="btn btn-link btn-sm text-decoration-none fw-semibold small text-primary">View All Notifications</a>
                </div>
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <button class="btn btn-light rounded-pill d-flex align-items-center gap-2 p-1 pe-3 border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-circle">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="d-none d-md-inline small fw-semibold text-dark">{{ Auth::user()->name }}</span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 p-2">
                <li class="px-2 py-1 border-bottom mb-1">
                    <div class="fw-bold small">{{ Auth::user()->name }}</div>
                    <div class="text-muted small text-truncate" style="max-width: 180px;">{{ Auth::user()->email }}</div>
                    <span class="badge bg-primary-subtle text-primary mt-1 text-capitalize">{{ Auth::user()->role }}</span>
                </li>
                <li>
                    <a class="dropdown-item rounded-2 small" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a class="dropdown-item rounded-2 small" href="{{ route('calendar.index') }}">
                        <i class="bi bi-calendar3 me-2"></i> Deadlines Calendar
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item rounded-2 small text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
