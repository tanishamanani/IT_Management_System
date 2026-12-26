@extends('admin.layout.app')

@section('title', 'Archived Jobs')

@section('content')

{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
    :root {
        --tech-cyan: #00bcd4;
        --tech-navy: #1e293b;
    }

    .table-container {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 25px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .page-title-text {
        color: var(--tech-navy);
        font-weight: 800;
    }

    #TrashTable thead th {
        background-color: #f8fafc;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        padding: 15px;
        border: none;
    }

    /* Fix DataTables Dropdown Overlap */
    .dataTables_length select {
        padding-right: 35px !important;
        background-position: right 10px center !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
    }

    .btn-restore {
        border-color: var(--tech-cyan);
        color: var(--tech-cyan);
    }
    .btn-restore:hover {
        background-color: var(--tech-cyan);
        color: white;
    }
</style>

<div class="main-content p-4">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title-text mb-0 text-danger"><i class="fas fa-trash-alt me-2"></i>Recycle Bin</h3>
            <p class="text-muted small">Archived Job Openings (Deleted Records)</p>
        </div>
        <a href="{{ route('job') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Active Jobs
        </a>
    </div>

    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="TrashTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job Title</th>
                        <th>Type</th>
                        <th>Deleted On</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td class="fw-bold text-muted">#{{ $job->id }}</td>
                        <td>
                            <div class="fw-bold text-navy">{{ $job->title }}</div>
                            <div class="smaller text-muted">{{ $job->category }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 10px;">
                                {{ strtoupper($job->job_type) }}
                            </span>
                        </td>
                        <td>
                            <div class="small text-danger fw-bold">
                                {{ $job->deleted_at->format('d M, Y') }}
                            </div>
                            <div class="smaller text-muted" style="font-size: 10px;">
                                {{ $job->deleted_at->diffForHumans() }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-2">
                                {{-- Restore Button --}}
                                <button class="btn btn-sm btn-restore rounded-pill px-3" 
                                        onclick="restoreJob({{ $job->id }}, this)">
                                    <i class="fas fa-undo me-1"></i> Restore
                                </button>

                                {{-- Force Delete Button (Permanent) --}}
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                                        onclick="forceDeleteJob({{ $job->id }}, this)">
                                    <i class="fas fa-times-circle me-1"></i> Permanent Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
$(document).ready(function() {
    $('#TrashTable').DataTable({
        "order": [[3, "desc"]], // Sort by deletion date
        "pageLength": 10,
        "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
        "language": {
            "lengthMenu": "Show _MENU_",
            "search": "_INPUT_",
            "searchPlaceholder": "Search trash..."
        }
    });
});

// RESTORE LOGIC
function restoreJob(jobID, btn) {
    if(!confirm('Bring this job back to the active list?')) return;

    axios.post(`{{ url('api/jobs/restore') }}/${jobID}`)
        .then(response => {
            if(response.data.status === 1) {
                $(btn).closest('tr').fadeOut(500, function() {
                    $(this).remove();
                });
            }
        })
        .catch(error => {
            alert('Restore failed: ' + (error.response?.data?.message || 'Error'));
        });
}

// PERMANENT DELETE LOGIC
function forceDeleteJob(jobID, btn) {
    if(!confirm('WARNING: This will permanently delete the job and all related data. This cannot be undone!')) return;

    axios.delete(`{{ url('job-openings/force-delete') }}/${jobID}`)
        .then(response => {
            if(response.data.status === 1) {
                $(btn).closest('tr').fadeOut(500, function() {
                    $(this).remove();
                });
            }
        })
        .catch(error => {
    console.error(error.response.data); // Look at the Console in Inspect Element
    alert('System Error: Check the console for details.');
});
        /*.catch(error => {
            alert('Delete failed. It might still have foreign key constraints.');
        });*/
}
</script>
@endsection