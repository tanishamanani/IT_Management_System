<header id="header" class="header sticky-top">
  <div class="container-fluid">
    <div class="header-content d-flex align-items-center justify-content-between">
      
      <a href="{{ url('/') }}" class="logo d-flex align-items-center">
        <img src="{{ asset('assets/img/TS_logo_6.png') }}" alt="TechSys Logo" class="logo-img">
        <h1 class="sitename mb-0 ms-2">TechSys</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul class="nav-list mb-0">
          <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
          <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
          <li><a href="{{ route('careers.jobs') }}" class="{{ request()->routeIs('careers.jobs') ? 'active' : '' }}">Job Openings</a></li>
          <li><a href="{{ route('support.show') }}" class="{{ request()->routeIs('support.show') ? 'active' : '' }}">Support</a></li>
          <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
          
         @auth
            @if(Auth::user()->role == 1)
            <li class="dropdown">
              <a href="#" class="{{ request()->is('attendance*') ? 'active' : '' }}">
                <span>Menu</span> 
                <i class="bi bi-chevron-down toggle-dropdown"></i>
              </a>
              <ul>
                <li>
                  <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                    <i class="bi bi-camera me-2"></i> Mark Attendance
                  </a>
                </li>
                <li>
                  <a href="{{ route('employee.dashboard') }}" class="{{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Tasks Assigned
                  </a>
                </li>
                <li>
                  <a href="{{ route('attendance.history') }}" class="{{ request()->routeIs('attendance.history') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check me-2"></i> Attendance History
                  </a>
                </li>
                <li>
                  <a href="{{ route('leave.leave_index') }}" class="{{ request()->routeIs('leave.leave_index') ? 'active' : '' }}">
                    <i class="bi bi-door-open me-2"></i> Leave Application
                  </a>
                </li>
                <li>
                  <a href="{{ route('holidays.calendar') }}" class="{{ request()->routeIs('holidays.calendar') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-event me-2"></i> Holiday Calendar
                  </a>
                </li>
              </ul>
            </li>
            @endif
          @endauth

        </ul>
      </nav>

      <div class="auth-section d-flex align-items-center">
    @guest
        <a href="{{ url('/login') }}" class="auth-btn me-2">Login</a>
        <a href="{{ url('/register') }}" class="auth-btn auth-btn-primary">Register</a>
    @else
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center dropdown-toggle text-decoration-none" 
               id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" 
               style="color: #0f172a; outline: none;">
                
                <i class="bi bi-person-circle fs-3 me-1" style="color: #0ea5e9;"></i> 
                <span class="d-none d-md-inline fw-bold small ms-1" style="color: #0f172a;">Account</span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2" aria-labelledby="profileDropdown" style="min-width: 200px;">
                <li>
                    <div class="px-3 py-3 rounded-4 mb-2" style="background: #f8fafc;">
                        <p class="mb-0 small fw-bold text-dark">{{ Auth::user()->name }}</p>
                        <p class="mb-0 text-muted" style="font-size: 0.7rem;">{{ Auth::user()->email }}</p>
                    </div>
                </li>
                
                <li>
                    <a class="dropdown-item py-2 rounded-3" href="{{ route('user.layout.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
              
                <li>
                    <a class="dropdown-item py-2 rounded-3" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-gear me-2"></i> Profile Settings
                    </a>
                </li>
                
                <li><hr class="dropdown-divider mx-2"></li>
                
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                       <button type="submit" class="dropdown-item py-2 rounded-3 text-danger fw-bold" 
                              onclick="return confirm('Confirm Logout: Do you want to end your session?')">
                          <i class="bi bi-box-arrow-right me-2"></i> Log Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    @endguest
    
    <i id="mobile-toggle" class="bi bi-list mobile-nav-toggle d-lg-none ms-3" style="cursor: pointer;"></i>
</div>
    </div>
  </div>
</header>

<style>
/* --- KEEPING YOUR DESIGN --- */
.header { position: sticky; top: 0; z-index: 2000; background: rgba(10, 15, 25, 0.9); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(6, 182, 212, 0.15); }
.header-content { padding: 16px 24px; max-width: 1400px; margin: 0 auto; }
.logo-img { height: 50px; }
.sitename { color: #fff; font-size: 1.5rem; font-weight: 700; }

.navmenu ul { list-style: none; display: flex; gap: 4px; padding: 0; margin: 0; }
.navmenu ul li a { color: rgba(255, 255, 255, 0.75); text-decoration: none; padding: 10px 20px; transition: 0.3s; display: block; }
.navmenu ul li a:hover, .navmenu ul li a.active { color: #fff; background: rgba(6, 182, 212, 0.1); border-radius: 8px; }

/* Desktop Media Query */
@media (min-width: 992px) 
{
  .navmenu {
     display: block;
 }
  .mobile-nav-toggle { 
    display: none;
   }
  .navmenu .dropdown ul { position: absolute; 
  top: 100%;
  left: 0; 
  background: #0f172a; 
  border: 1px solid rgba(6, 182, 212, 0.2);
  visibility: hidden;
  opacity: 0;
  transition: 0.3s; 
  min-width: 200px;
  border-radius: 8px;
  flex-direction: column; 
  }
  
  .navmenu .dropdown:hover > ul {
     visibility: visible; opacity: 1; 
    }
}

/* 1. Fix Desktop Dropdown Text Color */
.navmenu .dropdown ul li a {
  color: rgba(255, 255, 255, 0.7) !important;
  font-size: 0.95rem;
  padding: 10px 20px;
}

.navmenu .dropdown ul li a:hover,
.navmenu .dropdown ul li a.active {
  color: #fff !important;
  background: rgba(6, 182, 212, 0.15);
}

/* 2. Fix User Avatar Dropdown (Bootstrap Default) */
.dropdown-menu {
  background-color: #0f172a !important; /* Matches your theme */
  border: 1px solid rgba(6, 182, 212, 0.2) !important;
}

.dropdown-item {
  color: rgba(255, 255, 255, 0.8) !important;
}

.dropdown-item:hover {
  background-color: rgba(6, 182, 212, 0.1) !important;
  color: #fff !important;
}



/* Auth Buttons */
.auth-btn {
  color: #fff !important;
  text-decoration: none;
  padding: 8px 20px;
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.1);
  font-weight: 600;
  font-size: 0.9rem;
}

.auth-btn-primary { background: linear-gradient(135deg, #06b6d4, #22d3ee); color: #000 !important; border: none; }
.user-avatar { font-size: 1.8rem; color: #06b6d4; cursor: pointer; }
/* --- MOBILE NAVIGATION (Fixed for better visibility) --- */
@media (max-width: 991px) {
  /* 1. Ensure toggle is always on top of the overlay */
  .mobile-nav-toggle {
    display: block !important;
    color: #fff !important;
    font-size: 2rem;
    cursor: pointer;
    z-index: 10001 !important; 
    position: relative;
  }

  /* 2. The Full Screen Overlay */
  .navmenu {
    position: fixed !important; 
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 100vh !important; /* Forces it to cover the home page */
    background: rgba(10, 15, 25, 0.98) !important; 
    backdrop-filter: blur(15px);
    padding: 100px 0 40px 0 !important; 
    z-index: 10000 !important; /* Sits above everything else */
    visibility: hidden;
    opacity: 0;
    transition: 0.3s ease-in-out;
    display: flex !important;
    flex-direction: column;
    overflow-y: auto;
  }

  /* 3. Toggle Class */
  body.mobile-nav-active .navmenu {
    visibility: visible !important;
    opacity: 1 !important;
  }

  /* 4. Center the Links vertically */
  .navmenu ul {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: flex-start !important;
    list-style: none;
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    border: none !important;
  }

  .navmenu ul li {
    width: 100%;
    max-width: 400px; /* Keeps links from stretching too wide on tablets */
  }

  .navmenu ul li a {
    padding: 20px !important;
    font-size: 1.6rem !important; 
    color: #fff !important;
    display: block;
    text-align: center;
    text-decoration: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  }

  /* Dropdown styling for full screen */
  .navmenu .dropdown ul {
    position: static;
    display: none;
    background: rgba(255, 255, 255, 0.03);
    padding: 0;
  }
  
  .navmenu .dropdown.active > ul {
    display: block !important;
  }

  /* 5. Prevent background home page from scrolling when menu is open */
  body.mobile-nav-active {
    overflow: hidden !important;
  }
}
</style>