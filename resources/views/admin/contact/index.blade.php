@extends('admin.layout.app')

@section('title', 'Contact Submissions')

@section('content')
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

    #ContactTable thead th {
        background-color: #f8fafc;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        padding: 15px;
        border: none;
    }

    /* DataTables Dropdown Fix */
    .dataTables_length select {
        padding-right: 35px !important;
        background-position: right 10px center !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
    }
</style>

<div class="main-content p-4">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title-text mb-0">User Enquiries</h3>
            <p class="text-muted small">Manage and review contact form submissions</p>
        </div>
    </div>

    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="ContactTable">
                <thead>
                    <tr>
                        
                        <th>User Details</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr>
                       
                        <td>
                            <div class="fw-bold text-navy">{{ $msg->name }}</div>
                            <div class="smaller text-muted" style="font-size: 11px;">{{ $msg->email }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $msg->subject }}</span></td>
                        <td>
                            <div class="small text-muted" style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $msg->message }}">
                                {{ $msg->message }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="deleteMessage({{ $msg->id }}, this)">
                                    <i class="fas fa-trash-alt me-1"></i> Delete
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
    $('#ContactTable').DataTable({
        "order": [[0, "desc"]],
        "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
    });
});

function deleteMessage(id, btn) {
    if(!confirm('Are you sure you want to delete this enquiry?')) return;

    // Get the CSRF token from the meta tag (standard in Laravel layouts)
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    axios.delete(`{{ url('admin/contact') }}/${id}`, {
        headers: {
            'X-CSRF-TOKEN': token
        }
    })
    .then(res => {
        // We check for res.data.status because your controller returns it
        if(res.data.status == 1) {
            $(btn).closest('tr').fadeOut(500, function() { 
                $(this).remove(); 
            });
        } else {
            alert('Could not delete: ' + res.data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('Server Error: Make sure the route exists and you are logged in.');
    });
}
</script>
@endsection