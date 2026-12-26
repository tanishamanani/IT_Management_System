@extends('admin.layout.app')

@section('title', 'HR Dashboard | IT Management System')

@section('content')


<div class="container-fluid p-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold" style="color: #0f172a;">HR Management Dashboard</h3>
            <p style="color: #64748b;">Managing operations for {{ date('F Y') }}</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="cyan-card border-top-cyan">
                <h6 class="text-muted small fw-bold uppercase">Total Holidays</h6>
                <div class="d-flex justify-content-between align-items-end">
                    <h2 class="m-0 fw-bold">{{ $totalHolidays }}</h2>
                    <i class="fas fa-calendar-check text-cyan opacity-25" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="cyan-card border-top-cyan">
                <h6 class="text-muted small fw-bold uppercase">Job Applications</h6>
                <div class="d-flex justify-content-between align-items-end">
                    <h2 class="m-0 fw-bold">08</h2>
                    <i class="fas fa-user-tie text-cyan opacity-25" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="cyan-card bg-cyan text-white">
                <h6 class="small fw-bold uppercase">Next Holiday</h6>
                <p class="mb-0 fw-bold fs-5">{{ $upcomingHolidays->first()->title ?? 'None' }}</p>
                <small class="opacity-75">{{ $upcomingHolidays->first() ? \Carbon\Carbon::parse($upcomingHolidays->first()->holiday_date)->format('D, d M') : 'No schedule' }}</small>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="white-panel shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Upcoming Schedule</h5>
                    <a href="{{ route('holidays.admin') }}" class="text-cyan text-decoration-none small fw-bold">View Full Calendar →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr class="text-muted small">
                                <th class="border-0">DATE</th>
                                <th class="border-0">HOLIDAY NAME</th>
                                <th class="border-0 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingHolidays as $holiday)
                            <tr>
                                <td class="text-secondary">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('M d, Y') }}</td>
                                <td class="fw-bold text-dark">{{ $holiday->title }}</td>
                                <td class="text-center">
                                    <span class="badge-cyan">{{ $holiday->type }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center p-5 text-muted">No holidays listed.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="white-panel shadow-sm">
                <h5 class="fw-bold mb-4">HR Quick Actions</h5>
                <div class="d-grid gap-3">
                    <a href="{{ route('holidays.admin') }}" class="cyan-action-btn">
                        <i class="fas fa-calendar-plus me-3"></i> Add New Holiday
                    </a>
                    <a href="{{ route('ticket.table') }}" class="cyan-action-btn">
                        <i class="fas fa-clipboard-check me-3"></i> Review Tickets
                    </a>
                    <a href="{{ route('job') }}" class="cyan-action-btn">
                        <i class="fas fa-bullhorn me-3"></i> Review Job
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Cyan Theme Variables & Styles */
    .text-cyan { color: #00bcd4 !important; }
    .bg-cyan { background-color: #00bcd4 !important; }
    
    .cyan-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
    }
    
    .border-top-cyan { border-top: 4px solid #00bcd4; }
    .border-top-dark { border-top: 4px solid #1e293b; }

    .white-panel {
        background: white;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid #f1f5f9;
    }

    .badge-cyan {
        background: #ecfeff;
        color: #0891b2;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .cyan-action-btn {
        background: #f8fafc;
        color: #334155;
        padding: 18px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .cyan-action-btn:hover {
        background: #00bcd4;
        color: white;
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0, 188, 212, 0.2);
    }
</style>

@endsection