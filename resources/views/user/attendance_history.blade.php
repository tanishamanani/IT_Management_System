@extends('user.layout.app')

@section('title', 'My Attendance History')

@section('content')
<div class="container mt-4">
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">My Attendance Logs</h4>
            <a href="{{ route('attendance.index') }}" class="btn btn-info text-white rounded-pill">
                <i class="bi bi-camera"></i> Mark Today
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
                                 alt="Attendance Proof">
                        </td>
                        <td class="text-primary fw-semibold">
                            {{ $log->punch_in ? $log->punch_in->format('h:i A') : '--:--' }}
                        </td>
                        <td class="small">
                            @if($log->pause_time && $log->resume_time)
                                <span class="text-muted">
                                    {{ $log->pause_time->format('h:i') }} - {{ $log->resume_time->format('h:i') }}
                                </span>
                            @else
                                <span class="text-muted italic">No Break</span>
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
                            No attendance records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection