<nav class="topbar-nav" aria-label="Primary navigation">
    @auth
        <a href="{{ route('dashboard') }}" class="topbar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('courses.index') }}" class="topbar-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
        <a href="{{ route('students.index') }}" class="topbar-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>
    @else
        <a href="{{ route('register') }}" class="topbar-link {{ request()->routeIs('register') ? 'active' : '' }}">
            Register
        </a>
        <a href="{{ route('login') }}" class="topbar-link {{ request()->routeIs('login') ? 'active' : '' }}">
            Login
        </a>
    @endauth
</nav>

@auth
    <div class="admin-chip">
        <span class="admin-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <div class="admin-meta">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'User' }}</small>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
    </form>
@endauth
