@extends('admin.layout.app')

@section('content')
<div class="container mt-4">
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Attendance History: <span class="text-info">{{ $employee->name }}</span></h4>
                <p class="text-muted small mb-0">Reviewing logs for {{ $employee->email }}</p>
            </div>
            <a href="{{ route('admin.attendance.list') }}" class="btn btn-sm btn-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Photo</th>
                        <th>Punch In</th>
                        <th>Break Info</th>
                        <th>Punch Out</th>
                        <th>Total Work</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $log)
                    <tr>
                        <td>{{ date('D, d M Y', strtotime($log->attendance_date)) }}</td>
                        
                        <td>
                            <img src="{{ asset('storage/attendance/' . $log->photo) }}" 
                                 class="rounded shadow-sm border" 
                                 style="width: 50px; height: 50px; object-fit: cover;"
                                 alt="Proof">
                        </td>

                        <td class="text-primary fw-semibold">
                            {{ $log->punch_in ? $log->punch_in->format('h:i A') : '--:--' }}
                        </td>

                        <td class="small text-muted">
                            @if($log->pause_time && $log->resume_time)
                                {{ $log->pause_time->format('h:i A') }} - {{ $log->resume_time->format('h:i A') }}
                            @else
                                <em>No Break</em>
                            @endif
                        </td>

                        <td class="text-danger fw-semibold">
                            {{ $log->punch_out ? $log->punch_out->format('h:i A') : 'N/A' }}
                        </td>

                        <td>
                            <span class="badge bg-dark">
                                {{ $log->total_hours ?? '0.00' }} hrs
                            </span>
                        </td>

                        <td>
                            @if($log->status == 1)
                                <span class="badge bg-primary">Working</span>
                            @elseif($log->status == 2)
                                <span class="badge bg-warning text-dark">On Break</span>
                            @elseif($log->status == 3)
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-secondary">Unknown</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-info-circle d-block fs-2 mb-2"></i>
                            No attendance records found for this employee.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $history->links() }}
        </div>
    </div>
</div>
@endsection