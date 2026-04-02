<nav class="topbar">
    <a href="{{ route('home') }}" class="nav-brand">laravel<span>_practice</span></a>
    <div class="nav-divider"></div>
    <div class="nav-links">
        <a href="{{ route('home') }}"
           class="{{ request()->routeIs('home') ? 'active' : '' }}">
            Users
        </a>
        <a href="{{ route('add') }}"
           class="{{ request()->routeIs('add') ? 'active' : '' }}">
            Add User
        </a>
    </div>
</nav>
