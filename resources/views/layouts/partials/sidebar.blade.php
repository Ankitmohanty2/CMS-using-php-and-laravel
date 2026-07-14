<aside class="crm-sidebar" id="crmSidebar">
    <div class="sidebar-brand">
        <span class="sidebar-brand-mark"><i class="bi bi-hexagon-fill"></i></span>
        <div>
            <div class="sidebar-brand-title">{{ setting('company_name', 'Enterprise CRM') }}</div>
            <div class="sidebar-brand-sub">CRM Platform</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Overview</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
        </a>

        <div class="nav-section">CRM</div>
        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span>Customers</span>
        </a>
        <a href="{{ route('leads.index') }}" class="nav-link {{ request()->routeIs('leads.*') ? 'active' : '' }}">
            <i class="bi bi-bullseye"></i><span>Leads</span>
        </a>
        <a href="{{ route('companies.index') }}" class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
            <i class="bi bi-buildings"></i><span>Companies</span>
        </a>
        <a href="{{ route('contacts.index') }}" class="nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
            <i class="bi bi-person-vcard"></i><span>Contacts</span>
        </a>
        <a href="{{ route('deals.index') }}" class="nav-link {{ request()->routeIs('deals.*') ? 'active' : '' }}">
            <i class="bi bi-kanban"></i><span>Deals</span>
        </a>

        <div class="nav-section">Work</div>
        <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
            <i class="bi bi-check2-square"></i><span>Tasks</span>
        </a>
        <a href="{{ route('meetings.index') }}" class="nav-link {{ request()->routeIs('meetings.*') ? 'active' : '' }}">
            <i class="bi bi-camera-video"></i><span>Meetings</span>
        </a>
        <a href="{{ route('calendar.index') }}" class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i><span>Calendar</span>
        </a>
        <a href="{{ route('notes.index') }}" class="nav-link {{ request()->routeIs('notes.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i><span>Notes</span>
        </a>

        <div class="nav-section">Communicate</div>
        <a href="{{ route('emails.index') }}" class="nav-link {{ request()->routeIs('emails.*') ? 'active' : '' }}">
            <i class="bi bi-envelope"></i><span>Emails</span>
        </a>
        <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i><span>Notifications</span>
        </a>
        <a href="{{ route('files.index') }}" class="nav-link {{ request()->routeIs('files.*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i><span>Files</span>
        </a>

        <div class="nav-section">Insights</div>
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i><span>Reports</span>
        </a>
        <a href="{{ route('activities.index') }}" class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i><span>Activity</span>
        </a>

        <div class="nav-section">Admin</div>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i><span>Users</span>
        </a>
        <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i><span>Roles</span>
        </a>
        <a href="{{ route('settings.edit') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i><span>Settings</span>
        </a>
    </nav>
</aside>
