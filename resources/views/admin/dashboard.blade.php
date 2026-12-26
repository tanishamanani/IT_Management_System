@extends('admin.layout.app')

@section('title', 'Admin Dashboard')

@section('content')

<style>
    .text-navy { color: #1e293b; }
    .text-cyan { color: #00bcd4; }
    .bg-cyan { background-color: #00bcd4 !important; }

    /* Stats Card Styling */
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
        display: flex;
        align-items: center;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 15px;
    }
    
    /* Background variants for icons */
    .bg-light-cyan { background: rgba(0, 188, 212, 0.1); color: #00bcd4; }
    .bg-light-navy { background: rgba(30, 41, 59, 0.1); color: #1e293b; }
    .bg-light-success { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
    .bg-light-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .bg-light-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    /* Activity Feed Styling */
    .activity-feed {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }
    .feed-item {
        padding: 15px 0;
        border-bottom: 1px solid #f8fafc;
        display: flex;
        align-items: center;
        transition: background 0.2s;
    }
    .feed-item:hover { background: #fdfdfd; }
    .feed-item:last-child { border: none; }
    
    .log-badge {
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 20px;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 4px;
        display: inline-block;
    }
</style>

<div class="container-fluid py-3">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-navy mb-1">System Overview</h2>
            <p class="text-muted mb-0">Real-time insights for the TechSys Portal.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-light-navy p-2 text-dark border">
                <i class="fas fa-clock me-1 text-cyan"></i> {{ date('D, M d, Y') }}
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-light-cyan"><i class="fas fa-users"></i></div>
                <div>
                    <h6 class="text-muted mb-0">Total Users</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['total_users'] ?? '0' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-light-success"><i class="fas fa-fingerprint"></i></div>
                <div>
                    <h6 class="text-muted mb-0">Today's Attendance</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['attendance_today'] ?? '0' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-light-warning"><i class="fas fa-tasks"></i></div>
                <div>
                    <h6 class="text-muted mb-0">Active Tasks</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['active_tasks'] ?? '0' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-light-navy"><i class="fas fa-ticket-alt"></i></div>
                <div>
                    <h6 class="text-muted mb-0">Pending Tickets</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['open_tickets'] ?? '0' }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="activity-feed">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0 text-navy"><i class="fas fa-stream text-cyan me-2"></i> Recent Website Logs</h5>
                </div>

                @forelse($logs as $log)
                    <div class="feed-item">
                        <div class="stat-icon bg-light-{{ $log->log_color }} me-3" style="width: 42px; height: 42px; font-size: 1.1rem;">
                            <i class="fas {{ $log->log_icon }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="log-badge bg-light-{{ $log->log_color }}">{{ $log->log_type }}</span>
                            <div class="text-navy" style="font-size: 0.95rem;">{!! $log->log_message !!}</div>
                        </div>
                        <div class="text-end ms-3">
                            <small class="text-muted d-block">
                                {{ $log->display_date ? $log->display_date->diffForHumans() : 'Just now' }}
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-light mb-3"></i>
                        <p class="text-muted">No recent activity found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-4">
            <div class="activity-feed mb-4">
                <h5 class="fw-bold mb-4 text-navy">Project Health</h5>
                @php
                    $projects = [
                        ['name' => 'IT System Update', 'percent' => 85, 'color' => 'bg-cyan'],
                        ['name' => 'Leave Module', 'percent' => 45, 'color' => 'bg-warning'],
                        ['name' => 'Attendance Fix', 'percent' => 100, 'color' => 'bg-light-success']
                    ];
                @endphp
                @foreach($projects as $project)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="fw-bold text-navy">{{ $project['name'] }}</small>
                            <small class="text-muted">{{ $project['percent'] }}%</small>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 10px;">
                            <div class="progress-bar {{ $project['color'] }}" role="progressbar" style="width: {{ $project['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="activity-feed">
                <h5 class="fw-bold mb-3 text-navy">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('tasks.assign.create') }}" class="btn btn-light-cyan border-0 text-start p-3">
                        <i class="fas fa-plus-circle me-2"></i> Assign New Task
                    </a>
                    <a href="{{ route('admin.tasks.status') }}" class="btn btn-light-navy border-0 text-start p-3" style="background: #f8fafc;">
                        <i class="fas fa-search me-2"></i> Check Task Status
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection