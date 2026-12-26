@extends('user.layout.app')

@section('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

* {
    font-family: 'Plus Jakarta Sans', sans-serif;
    box-sizing: border-box;
}

:root {
    --tech-navy: #0f172a;
    --tech-cyan: #38bdf8;
    --tech-blue: #0ea5e9;
    --glass-bg: rgba(255, 255, 255, 0.7);
    --glass-border: rgba(255, 255, 255, 0.4);
}

body.index-page {
    background: #f1f5f9;
    background-image: 
        radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.1) 0px, transparent 50%),
        radial-gradient(at 100% 100%, rgba(15, 23, 42, 0.05) 0px, transparent 50%);
    min-height: 100vh;
}

.dashboard-wrapper {
    padding: 3rem 0;
}

/* ================= WELCOME BANNER ================= */
.welcome-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2.5rem;
    margin-bottom: 3rem;
    background: var(--tech-navy);
    border-radius: 28px;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    position: relative;
    overflow: hidden;
}

.welcome-banner::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, transparent 70%);
}

.welcome-title {
    font-size: 1.8rem;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 0.2rem;
}

.welcome-subtitle {
    color: #94a3b8;
    font-size: 1rem;
}

.welcome-avatar {
    width: 65px;
    height: 65px;
    background: linear-gradient(135deg, var(--tech-cyan), var(--tech-blue));
    border-radius: 20px;
    display: grid;
    place-items: center;
    font-size: 1.8rem;
    color: white;
    box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3);
}

/* ================= GLASS FEATURE CARDS ================= */
.feature-card {
    background: var(--glass-bg);
    backdrop-filter: blur(12px);
    border: 1px solid var(--glass-border);
    border-radius: 30px;
    padding: 2rem;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

.feature-card:hover {
    transform: translateY(-12px);
    background: #ffffff;
    box-shadow: 0 30px 60px rgba(15, 23, 42, 0.1);
    border-color: var(--tech-cyan);
}

.feature-label {
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #64748b;
    margin-bottom: 0.5rem;
}

.feature-value {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--tech-navy);
    line-height: 1;
    margin-bottom: 1rem;
}

.border-cyan-top { border-top: 4px solid var(--tech-cyan) !important; }
.border-warning-top { border-top: 4px solid #f59e0b !important; }
.border-info-top { border-top: 4px solid var(--tech-blue) !important; }

.btn-outline-cyan {
    color: var(--tech-navy);
    border: 1.5px solid var(--tech-cyan);
    font-weight: 700;
    border-radius: 12px;
    transition: 0.3s;
}

.btn-outline-cyan:hover {
    background: var(--tech-cyan);
    color: white;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.welcome-banner { animation: slideUp 0.6s ease-out forwards; }
.feature-card-anim { opacity: 0; animation: slideUp 0.6s ease-out forwards; }


/* ================= DEADLINE ALERT ================= */
.glass-alert {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1.5px solid #f59e0b;
    border-radius: 20px;
    padding: 1.5rem;
    animation: slideUp 0.6s ease-out forwards;
    box-shadow: 0 10px 30px -10px rgba(245, 158, 11, 0.2);
}

.pulse-bell {
    animation: bell-ring 2s infinite;
    color: #f59e0b;
    display: inline-block;
}

@keyframes bell-ring {
    0%, 100% { transform: rotate(0); }
    10% { transform: rotate(15deg); }
    20% { transform: rotate(-15deg); }
    30% { transform: rotate(10deg); }
    40% { transform: rotate(-10deg); }
}
#dismissDeadline {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

#dismissDeadline:hover {
    background: rgba(0, 0, 0, 0.05);
    color: #ef4444;
}

</style>
@endsection

@section('content')
<div class="dashboard-wrapper">
    <div class="container">
        
        <div class="welcome-banner">
            <div class="d-flex align-items-center gap-4">
                <div class="welcome-avatar">
                    <i class="bi bi-person-check"></i>
                </div>
                <div>
                    <h1 class="welcome-title">Welcome back, {{ auth()->user()->name }}!</h1>
                    <p class="welcome-subtitle mb-0" id="dynamic-greeting">Loading your workspace...</p>
                </div>
            </div>
            <div class="d-none d-md-block" style="z-index: 2;">
                <span class="badge rounded-pill px-4 py-2" style="background: rgba(56, 189, 248, 0.1); color: var(--tech-cyan); border: 1px solid rgba(56, 189, 248, 0.2);">
                    <i class="bi bi-clock-history me-2"></i> {{ date('D, M d, Y') }}
                </span>
            </div>
        </div>

        @if(Auth::user()->role == 1)
          @php
            // We query the TaskUser model because that's where the user_id and status are stored
            $urgentTasks = \App\Models\TaskUser::where('user_id', auth()->user()->id)
                ->where('status', '!=', 'completed') // Status is in task_user table
                ->whereHas('task', function($query) {
                    // Deadline is in the tasks table
                    $query->whereDate('deadline', '<=', now()->addDays(2))
                        ->whereDate('deadline', '>=', now());
                })->count();
        @endphp

           @if($urgentTasks > 0)
            <div class="glass-alert mb-5 d-flex align-items-center justify-content-between" id="deadlineAlert">
                <div class="d-flex align-items-center gap-4">
                    <div class="pulse-bell">
                        <i class="fas fa-bell fa-2x"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Deadline Reminder</h5>
                        <p class="mb-0 text-muted small">
                            ⚠️ You have <strong>{{ $urgentTasks }}</strong> tasks due within 48 hours.
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('employee.dashboard') }}" class="btn btn-warning fw-bold px-4 rounded-pill shadow-sm">
                        Review
                    </a>
                    <button type="button" class="btn btn-outline-secondary border-0 rounded-circle" id="dismissDeadline" title="Dismiss for now">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            @endif
            @endif

        @if(Auth::user()->role <= 1)
            <div class="row g-4">
                
                <div class="col-md-6 col-lg-3 feature-card-anim" style="animation-delay: 0.1s;">
                    <div class="feature-card border-cyan-top">
                        <h6 class="feature-label">Support Tickets</h6>
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="feature-value mb-0">{{ $ticketCount }}</h2>
                            <i class="fas fa-ticket-alt fa-2x text-info opacity-25"></i>
                        </div>

                        @php
                            $latestTicket = \App\Models\SupportTicket::where('email', auth()->user()->email)
                                            ->latest('id')
                                            ->first();
                        @endphp

                        @if($latestTicket)
                            <a href="{{ route('tickets.show') }}" class="btn btn-sm btn-outline-cyan mt-4 w-100">
                                Track Latest Status
                            </a>
                        @else
                            <button class="btn btn-sm btn-outline-secondary mt-4 w-100" disabled>
                                No Active Tickets
                            </button>
                        @endif
                    </div>
                </div>


                @if(Auth::user()->role == 0)
    @php
        // Check if any application exists for the current user's email
        $hasApplications = \App\Models\CarrierApplication::where('email', Auth::user()->email)->exists();
    @endphp

    <div class="col-md-6 col-lg-3 feature-card-anim" style="animation-delay: 0.2s;">
        <div class="feature-card border-cyan-top">
            <h6 class="feature-label">Job Applications</h6>
            <div class="d-flex align-items-center justify-content-between">
                <h2 class="feature-value mb-0">{{ $jobAppCount }}</h2>
                <i class="fas fa-briefcase fa-2x text-info opacity-25"></i>
            </div>
            
            {{-- Conditional Button Logic --}}
            @if($hasApplications)
                <a href="{{ route('user.applications') }}" class="btn btn-sm btn-outline-cyan mt-4 w-100">
                    View History
                </a>
            @else
                <button class="btn btn-sm btn-outline-secondary mt-4 w-100" disabled>
                    No Applications Found
                </button>
            @endif
        </div>
    </div>
@endif



                <!--@if(Auth::user()->role == 0)
                <div class="col-md-6 col-lg-3 feature-card-anim" style="animation-delay: 0.2s;">
                    <div class="feature-card border-cyan-top">
                        <h6 class="feature-label">Job Applications</h6>
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="feature-value mb-0">{{ $jobAppCount }}</h2>
                            <i class="fas fa-briefcase fa-2x text-info opacity-25"></i>
                        </div>
                        <a href="{{ route('user.applications') }}" class="btn btn-sm btn-outline-cyan mt-4 w-100">View History</a>
                    </div>
                </div>
                @endif-->

        
                @if(Auth::user()->role == 1)
                <div class="col-md-6 col-lg-3 feature-card-anim" style="animation-delay: 0.3s;">
                    <div class="feature-card border-warning-top">
                        <h6 class="feature-label">Pending Leaves</h6>
                            <div class="d-flex align-items-center justify-content-between">
                            <h2 class="feature-value mb-0 text-warning">{{ $pendingLeaves }}</h2>
                            <span class="badge {{ ($latestLeaveStatus ?? '') == 'approved' ? 'bg-success' : 'bg-warning' }} text-uppercase">
                            {{ $latestLeaveStatus ?? 'No Request' }}
                            </span>
                            </div>
                        <p class="small text-muted mt-3 mb-0">Status: {{ ucfirst($latestLeaveStatus ?? 'None') }}</p>
                        <a href="{{ route('leaves.history') }}" class="btn btn-sm btn-outline-cyan mt-4 w-100">View All Leaves</a>
                    </div>
                </div>
               

                    <div class="col-md-6 col-lg-3 feature-card-anim" style="animation-delay: 0.4s;">
                        <div class="feature-card border-info-top">
                            <h6 class="feature-label">Task Updates</h6>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <h2 class="feature-value mb-0">{{ $pendingTasks }}</h2>
                                    <small class="text-muted fw-bold">PENDING</small>
                                </div>
                                <div class="text-end">
                                    <h4 class="mb-0 fw-bold text-danger">{{ $unseenTasks }}</h4>
                                    <small class="text-danger fw-bold">NEW</small>
                                </div>
                            </div>
                            <a href="{{ route('employee.dashboard') }}" class="btn btn-sm btn-outline-cyan mt-4 w-100">View Tasks</a>
                        </div>
                    </div>

                    <div class="row g-4 mt-2">
                        <div class="col-lg-6 feature-card-anim" style="animation-delay: 0.5s;">
                            <div class="feature-card border-cyan-top h-100">
                                <h6 class="feature-label">Monthly Attendance</h6>
                                <div style="height: 300px; position: relative;">
                                    <canvas id="attendanceChart"></canvas>
                                </div>
                                <div class="mt-3 text-center small text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Based on current month records
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 feature-card-anim" style="animation-delay: 0.6s;">
                            <div class="feature-card border-info-top h-100">
                                <h6 class="feature-label">Task Analysis</h6>
                                <div style="height: 300px; position: relative;">
                                    <canvas id="taskStatusChart"></canvas>
                                </div>
                                <div class="mt-3 text-center small text-muted">
                                    <i class="bi bi-graph-up-arrow me-1"></i> Real-time productivity tracking
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        @endif
    </div> 
</div> 
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const hour = new Date().getHours();
    const greetElement = document.getElementById('dynamic-greeting');
    if (hour < 12) greetElement.innerText = "Good morning! Ready for a fresh start?";
    else if (hour < 17) greetElement.innerText = "Good afternoon! Your workspace is ready.";
    else greetElement.innerText = "Good evening! Wrapping up for the day?";

    document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            const icon = card.querySelector('.fas');
            if(icon) icon.style.transform = 'scale(1.2) rotate(-8deg)';
        });
        card.addEventListener('mouseleave', () => {
            const icon = card.querySelector('.fas');
            if(icon) icon.style.transform = 'scale(1) rotate(0deg)';
        });
    });

// DEADLINE ALERT DISMISS FUNCTION
    $(document).ready(function() {
    // Check if the user already dismissed the alert in this session
    if (sessionStorage.getItem('deadlineDismissed') === 'true') {
        $('#deadlineAlert').hide();
    }

    // Dismiss Logic
    $('#dismissDeadline').on('click', function() {
        $('#deadlineAlert').fadeOut(400, function() {
            // Store the dismissal in the browser session
            sessionStorage.setItem('deadlineDismissed', 'true');
            $(this).remove();
        });
    });
});


// =================CHARTS=============

// --- Attendance Pie Chart ---
const ctxAttendance = document.getElementById('attendanceChart').getContext('2d');
new Chart(ctxAttendance, {
    type: 'pie',
    data: {
        labels: ['Present/Done', 'Absent', 'On Leave'],
        datasets: [{
            data: [{{ $presentCount }}, {{ $absentCount }}, {{ $leaveCount }}],
            backgroundColor: [
                '#38bdf8', // Cyan for Present
                '#0f172a', // Navy for Absent
                '#94a3b8'  // Gray for Leave
            ],
            borderWidth: 0,
            hoverOffset: 15
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: { 
                position: 'bottom', 
                labels: { 
                    usePointStyle: true, 
                    padding: 20,
                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 }
                } 
            }
        }
    }
});


// --- 2. Task Status Doughnut Chart ---
const ctxTasks = document.getElementById('taskStatusChart').getContext('2d');
new Chart(ctxTasks, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Ongoing', 'Pending'],
        datasets: [{
            // Pass real numbers from PHP
            data: [
                {{ $taskStats->completed ?? 0 }}, 
                {{ $taskStats->ongoing ?? 0 }}, 
                {{ $taskStats->pending ?? 0 }}
            ],
            backgroundColor: ['#10b981', '#38bdf8', '#f59e0b'],
            borderRadius: 5
        }]
    }
});

</script>
@endsection