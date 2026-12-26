@extends('admin.layout.app')

@section('title', 'Employee Attendance Log')

@section('page-title', 'Employee Attendance Log')

@section('content')

<style>
    .text-navy { color: #001f3f; } /* Ensuring navy consistency */
    
    .btn-navy-outline {
        border: 2px solid #001f3f;
        color: #001f3f;
        background: transparent;
        transition: all 0.3s ease;
    }

    .btn-navy-outline:hover {
        background: #001f3f;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 31, 63, 0.2) !important;
    }
    
    /* Optional: Icon animation on hover */
    .btn-navy-outline:hover i {
        transform: scale(1.1);
    }
</style>


<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4 text-navy">Attendance Overview <span class="text-muted small fs-6">{{ date('M d, Y') }}</span></h3>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-5 border-info">
                <small class="text-muted fw-bold">TOTAL STAFF</small>
                <h2 class="fw-800 mb-0">{{ $stats['total_staff'] }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary text-white">
                <small class="fw-bold opacity-75">CURRENTLY WORKING</small>
                <h2 class="fw-800 mb-0">{{ $stats['working'] }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-warning text-dark">
                <small class="fw-bold opacity-75">ON BREAK</small>
                <h2 class="fw-800 mb-0">{{ $stats['on_break'] }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success text-white">
                <small class="fw-bold opacity-75">COMPLETED SHIFT</small>
                <h2 class="fw-800 mb-0">{{ $stats['done'] }}</h2>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.attendance.list') }}" class="btn btn-navy-outline rounded-pill px-4 shadow-sm fw-semibold">
            <i class="bi bi-people-fill me-2"></i> View Employee List
        </a> <br/><br/>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Today's Active Logs</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Photo</th>
                        <th>Clock In</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todayLogs as $log)
                    <tr>
                        <td class="ps-4 fw-bold text-navy">{{ $log->user->name }}</td>
                        <td>
                            <img src="{{ asset('storage/attendance/' . $log->photo) }}" class="rounded shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                        </td>
                        <td class="text-primary fw-semibold">{{ $log->punch_in->format('h:i A') }}</td>
                        <td>
                            @if($log->status == 1) <span class="badge bg-primary">Working</span>
                            @elseif($log->status == 2) <span class="badge bg-warning text-dark">On Break</span>
                            @elseif($log->status == 3) <span class="badge bg-success">Completed</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.attendance.show', $log->user_id) }}" class="btn btn-sm btn-primary rounded-pill px-3">View Full History</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection