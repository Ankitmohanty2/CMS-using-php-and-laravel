<header class="crm-navbar">
    <div class="d-flex align-items-center gap-2 flex-grow-1">
        <button class="navbar-icon-btn" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <form class="navbar-search d-none d-md-block" action="{{ route('customers.index') }}" method="GET">
            <i class="bi bi-search"></i>
            <input type="search" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
        </form>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('notifications.index') }}" class="navbar-icon-btn" title="Notifications">
            <i class="bi bi-bell"></i>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="notif-dot"></span>
            @endif
        </a>

        <div class="dropdown">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ user_avatar() }}" alt="{{ auth()->user()->name }}">
                <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person me-2"></i>Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('settings.edit') }}">
                        <i class="bi bi-gear me-2"></i>Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i>Log out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
