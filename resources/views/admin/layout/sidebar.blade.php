<div class="sidebar" id="sidebar">
    <div class="sidebar-logo d-flex align-items-center justify-content-between p-3">
        <div class="logo-container d-flex align-items-center">
            <img src="{{ asset('assets/img/TS_logo_6.png') }}" alt="TechSys Logo" height="40"> 
            <span class="logo-text ms-2 text-white">TechSys</span>
        </div>
        <div id="toggleSidebar" class="hamburger-icon" style="cursor: pointer; padding: 5px 10px;">
            <i class="fas fa-bars" style="font-size: 20px; color: #00bcd4;"></i>
        </div>
    </div>
    
    <div class="menu-items flex-grow-1 overflow-y-auto">

        @if(Auth::user()->role == 3)
            <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}" title="Admin Dashboard">
                <i class="fas fa-th-large"></i> <span>Admin Dashboard</span>
            </a>
           
            <div class="my-2 border-bottom border-secondary opacity-25"></div>

            <a href="{{ route('tasks.assign.create') }}" class="{{ Route::is('tasks.assign.create') ? 'active' : '' }}" title="Task Assign">
                <i class="fas fa-tasks"></i> <span>Task Assign</span>
            </a>
           

            <a href="{{ route('admin.attendance.today') }}" class="{{ Route::is('admin.attendance.today') ? 'active' : '' }}" title="Emp Attendance">
                <i class="fas fa-user-check"></i> <span>Emp Attendance</span>
            </a>

             <a href="{{ route('admin.leave.index') }}" class="{{ Route::is('admin.leave.index') ? 'active' : '' }}" title="Leave Applications">
                <i class="fas fa-envelope-open-text"></i> <span>Leave Applications</span>
            </a>


             <a href="{{ route('admin.users') }}" class="{{ Route::is('admin.users') ? 'active' : '' }}" title="User Management">
                <i class="fas fa-user-shield"></i> <span>User Management</span>
            </a>

            <div class="my-2 border-bottom border-secondary opacity-25"></div>

    
            
        @elseif(Auth::user()->role == 2)
            <a href="{{ route('hr.dashboard') }}" class="{{ Route::is('hr.dashboard') ? 'active' : '' }}" title="HR Dashboard">
                <i class="fas fa-user-tie"></i> <span>HR Dashboard</span>
            </a>

             <div class="my-2 border-bottom border-secondary opacity-25"></div>

        @endif


         <a href="{{ route('job') }}" class="{{ Route::is('job') ? 'active' : '' }}" title="Job Opening">
            <i class="fas fa-briefcase"></i> <span>Job Opening</span>
        </a>

       
         <a href="{{ route('career.table') }}" class="{{ Route::is('career.table') ? 'active' : '' }}" title="Career Applications">
            <i class="fas fa-file-signature"></i> <span>Career Applications</span>
        </a>

         <a href="{{ route('ticket.table') }}" class="{{ Route::is('ticket.table') ? 'active' : '' }}" title="Support Tickets">
            <i class="fas fa-ticket-alt"></i> <span>Support Tickets</span>
        </a>

        <a href="{{ route('holidays.admin') }}" class="{{ Route::is('holidays.admin') ? 'active' : '' }}" title="Holiday Form">
            <i class="bi bi-calendar2-event"></i> <span>Holiday Form</span>
        </a>

         <a href="{{ route('contact.index') }}" class="{{ Route::is('contact.index') ? 'active' : '' }}" title="Career Applications">
            <i class="fas fa-headset"></i> <span>Contact Applications</span>
        </a>

         <div class="my-2 border-bottom border-secondary opacity-25"></div>

        <li class="nav-item">
            <a href="{{ url('/jobs/trashed') }}" class="nav-link d-flex justify-content-between align-items-center {{ Route::is('jobs.trashed') ? 'active' : '' }}">
                <span>
                    <i class="nav-icon fas fa-trash-alt text-danger"></i>
                    <p class="d-inline">Recycle Bin</p>
                </span>
                @if($jobTrashCount > 0)
                    <span class="badge badge-danger shadow-sm">{{ $jobTrashCount }}</span>
                @endif
            </a>
        </li>

    </div>
</div>


