@extends('user.layout.app')

@section('title', 'My Attendance History')

@section('content')

<style>
    .punch-in-section, .working-section, .break-section {
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
<div class="container mt-4">

<div class="reporting-card p-4 shadow-sm rounded bg-white text-center">
    <h3>Daily Attendance</h3>
    <hr>

    @if(!$attendance || $attendance->status == 0)
        <div class="punch-in-section">
            <p>Ready to start your shift?</p>
            <a href="{{ route('attendance.capture') }}" class="btn btn-success btn-lg px-5">
            <i class="bi bi-camera"></i> Go to Punch In
        </a>
        </div>

    @elseif($attendance->status == 1)
        <div class="working-section">
            <div class="alert alert-info">You are currently clocked in.</div>
            <button class="btn btn-warning me-2" onclick="handleAction('pause')">
                <i class="bi bi-pause-fill"></i> Pause (Break)
            </button>
            <button class="btn btn-danger" onclick="handleAction('punch-out')">
                <i class="bi bi-stop-fill"></i> Punch Out
            </button>
        </div>

    @elseif($attendance->status == 2)
        <div class="break-section">
            <div class="alert alert-warning">You are on break.</div>
            <button class="btn btn-primary btn-lg px-5" onclick="handleAction('resume')">
                <i class="bi bi-play-circle"></i> Resume Work
            </button>
        </div>

    @elseif($attendance->status == 3)
        <div class="ended-section">
            <div class="alert alert-success">Shift Completed for Today!</div>
            <p>Total Hours: <strong>{{ $attendance->total_hours }} hrs</strong></p>
            <p class="text-muted small">Punch in will be available again tomorrow.</p>
        </div>
    @endif
</div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function handleAction(actionType) {
    Swal.fire({
        title: 'Confirm ' + actionType.replace('_', ' '),
        text: "Do you want to proceed with this action?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#00bcd4', // Your Cyan Theme color
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, proceed!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Run the AJAX only if confirmed
            $.ajax({
                url: '/attendance/' + actionType,
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    Swal.fire('Success!', 'Action recorded.', 'success');
                    setTimeout(() => { location.reload(); }, 1000);
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Something went wrong!', 'error');
                }
            });
        }
    });
}
</script>
@endsection