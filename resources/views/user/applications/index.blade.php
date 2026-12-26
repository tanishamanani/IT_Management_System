@extends('user.layout.app')

@section('title', 'My Applications')

@section('content')
<div class="container py-5" style="margin-top: 80px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" data-aos="fade-down">
        <div>
            <h3 class="fw-bold mb-1" style="color: #051438;">My Career Applications</h3>
            <p class="text-muted small mb-0">Track and manage your professional journey with TechSys.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ url('/job-process') }}" class="btn btn-process-guide px-4 py-2 shadow-sm">
                <i class="bi bi-info-circle me-2"></i>How Hiring Works
            </a>
        </div>
    </div>

    <div id="alert-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <div class="table-responsive bg-white shadow-sm rounded-4 p-3 border-0">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr class="text-muted small text-uppercase">
                    <th class="border-0">Job Title</th>
                    <th class="border-0">Applied On</th>
                    <th class="border-0">Status</th>
                    <th class="border-0 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>
                        <div class="fw-bold text-dark">{{ $app->job->title ?? 'Position' }}</div>
                        <small class="text-muted">{{ $app->category }}</small>
                    </td>
                    <td class="text-muted small">{{ \Carbon\Carbon::parse($app->entry_date)->format('d M, Y') }}</td>
                    <td>
                        @php
                            // Mapping dynamic styles to match your hiring process guide
                            $statusStyle = [
                                'pending'    => 'bg-warning text-dark',
                                'interview'  => 'bg-info text-white',
                                'onboarding' => 'bg-secondary text-white',
                                'selected'   => 'bg-success text-white',
                                'reject'     => 'bg-danger text-white',
                            ];
                            $badgeClass = $statusStyle[$app->status] ?? 'bg-light text-muted';
                        @endphp
                        <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill" style="font-size: 0.75rem;">
                            {{ ucfirst($app->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            @if($app->status === 'pending')
                                <a href="{{ route('user.career.edit', $app->id) }}" class="btn btn-sm btn-outline-primary px-3" style="border-radius: 6px 0 0 6px;">Edit</a>
                                <button onclick="deleteApp({{ $app->id }}, this)" class="btn btn-sm btn-outline-danger px-3" style="border-radius: 0 6px 6px 0;">Delete</button>

                            @elseif($app->status === 'reject')
                                <button onclick="deleteApp({{ $app->id }}, this)" class="btn btn-sm btn-outline-danger px-3" style="border-radius: 6px;">Remove</button>
                            
                            @else
                                <span class="badge bg-light text-muted border py-2 px-3" style="border-radius: 8px;">
                                    <i class="bi bi-lock-fill me-1"></i> Locked
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    /* Custom Modern Button Hover */
    .btn-process-guide {
        border-radius: 12px;
        border: 2px solid #224abe;
        color: #224abe;
        background: transparent;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
    }

    .btn-process-guide:hover {
        background-color: #224abe;
        color: #ffffff !important;
        transform: translateY(-3px); /* Lifts the button slightly */
        box-shadow: 0 8px 15px rgba(34, 74, 190, 0.25); /* Adds a soft themed glow */
    }

    .btn-process-guide:active {
        transform: translateY(-1px);
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function deleteApp(id, btn) {
    if(!confirm('Are you sure you want to delete this application?')) return;
    axios.delete(`{{ url('api/career_delete') }}/${id}`)
        .then(res => {
            if(res.data.status === 1) {
                // 1. Remove the row with an animation
                $(btn).closest('tr').fadeOut(500);
                // 2. Show Success Alert dynamically
                let alertHtml = `
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-trash-fill me-2"></i> Application deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
                $('#alert-container').html(alertHtml);
                autoHideAlerts();
            } else {
                alert('Server error: Could not delete.');
            }
        })
        .catch(err => {
            console.error(err);
            let errorHtml = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i> Failed to delete application.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
            $('#alert-container').html(errorHtml);
        });
}

// Function to auto-hide alerts after 4 seconds
function autoHideAlerts() {
    setTimeout(function() {
        $(".alert").fadeOut('slow', function() {
            $(this).remove();
        });
    }, 4000);
}

// Run on page load for session messages
$(document).ready(function() {
    autoHideAlerts();
});
</script>
@endsection