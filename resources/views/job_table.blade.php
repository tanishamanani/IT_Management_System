@extends('admin.layout.app')

@section('title', 'Job Openings')

@section('content')

{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
    :root {
        --tech-cyan: #00bcd4;
        --tech-navy: #1e293b;
    }

    /* Glassmorphism Container */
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
        letter-spacing: -0.5px;
    }

    /* Table & Header Styling */
    #jobTable thead th {
        background-color: #f8fafc;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
    }

    /* Fixed Add Button */
    .add-btn {
        background-color: var(--tech-cyan);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 188, 212, 0.2);
    }

    .add-btn:hover {
        background-color: #00acc1;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 188, 212, 0.3);
    }

    /* Fix DataTables Dropdown Overlap */
    .dataTables_length select {
        padding-right: 35px !important;
        background-position: right 10px center !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        margin: 0 5px;
    }

    .dataTables_filter input {
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        padding: 6px 12px;
    }

    /* Job Type Badges */
    .badge-job {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .type-fulltime { background: rgba(0, 188, 212, 0.1); color: var(--tech-cyan); }
    .type-contract { background: rgba(30, 41, 59, 0.1); color: var(--tech-navy); }

    .action-link {
        transition: all 0.2s;
    }
    .action-link:hover {
        transform: scale(1.1);
    }
</style>

<div class="main-content p-4">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title-text mb-0">Job Openings</h3>
            <p class="text-muted small">Manage current career opportunities and listings</p>
        </div>
        <a href="{{ url('/jobs') }}" class="add-btn">
            <i class="fas fa-plus me-2"></i>Create New Job
        </a>
    </div>

    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="jobTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job Info</th>
                        <th>Details</th>
                        <th>Category</th>
                        <th>Created</th>
                        <th>Admin Logs</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td class="fw-bold text-muted">{{ $job->id }}</td>
                        <td>
                            <div class="fw-bold text-navy">{{ $job->title }}</div>
                            <div class="smaller text-muted">
                                <span class="badge badge-job {{ strtolower($job->job_type) == 'full-time' ? 'type-fulltime' : 'type-contract' }}">
                                    {{ $job->job_type }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="small text-muted text-truncate" style="max-width: 200px;" title="{{ $job->description }}">
                                {{ $job->description }}
                            </div>
                            <div class="smaller text-navy fw-bold" style="font-size: 11px;">
                                <i class="fas fa-users me-1"></i> {{ $job->positions }} Positions
                            </div>
                        </td>
                        <td>
                            <span class="text-muted small"><i class="fas fa-tag me-1 text-cyan"></i> {{ $job->category }}</span>
                        </td>
                        <td class="small">
                            <span class="text-muted">{{ $job->entery_date }}</span>
                        </td>
                        <td>
                            <div class="smaller" style="font-size: 10px;">
                                <div class="text-navy"><strong>By:</strong> {{ $job->creator->name ?? 'System' }}</div>
                                <div class="text-muted"><strong>Updated:</strong> {{ $job->update_date ?? 'N/A' }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ url('/job/'.$job->id.'/edit') }}" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3 action-link" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 action-link" 
                                        onclick="deleteJob({{ $job->id }}, this)" title="Delete">
                                    <i class="fas fa-trash"></i>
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
    $('#jobTable').DataTable({
        "order": [[0, "desc"]],
        "pageLength": 10,
        "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
        "language": {
            "lengthMenu": "Show _MENU_",
            "search": "_INPUT_",
            "searchPlaceholder": "Search job listings..."
        }
    });
});

function deleteJob(jobID, btn) {
    if(!confirm('Are you sure you want to Move this job listing to Recycle bin?')) return;

    // Use the full /api/ path
    axios.delete(`{{ url('api/job_delete') }}/${jobID}`)
        .then(response => {
            // Log the response to see exactly what the server says
            console.log('Server Response:', response.data);

            // Match this check to exactly what your Controller returns
            if(response.data.status === 1 || response.data.success === true) {
                $(btn).closest('tr').fadeOut(500, function() {
                    $(this).remove();
                });
            } else {
                alert("Server said: " + response.data.message);
            }
        })
        .catch(error => {
            console.error('Full Error Object:', error);
            
            if (error.response) {
                // The request was made and the server responded with a status code
                // that falls out of the range of 2xx
                alert(`Error ${error.response.status}: ${error.response.data.message || 'Check Laravel Logs'}`);
            } else {
                alert('Connection Error: Is the API reachable?');
            }
        });
}
</script>
@endsection