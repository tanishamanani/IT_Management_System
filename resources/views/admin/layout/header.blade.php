<nav class="main-header navbar navbar-expand navbar-light shadow-sm">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link fw-bold text-dark d-flex align-items-center" href="#">
                    <i class="fas fa-desktop text-cyan me-2"></i>
                    <span class="d-none d-sm-inline">TechSys Panel</span>
                    <span class="mx-2 text-muted">/</span>
                    <span class="text-secondary fw-normal">@yield('title', 'Dashboard')</span>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item d-none d-md-block me-3">
                <span class="text-muted small">Welcome, <strong class="text-dark">{{ Auth::user()->name }}</strong></span>
            </li>
            
            <li class="nav-item">
                <a class="nav-link px-2" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt text-secondary"></i>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link px-2 text-danger" 
                href="{{ route('logout') }}" 
                onclick="event.preventDefault(); if(confirm('Are you sure you want to log out?')) { document.getElementById('logout-form').submit(); }" 
                title="Logout">
                    <i class="fas fa-power-off"></i>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</nav>