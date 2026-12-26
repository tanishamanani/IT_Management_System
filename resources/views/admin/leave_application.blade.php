@extends('admin.layout.app')

@section('title', 'Leave Applications')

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

    /* Table Header Styling */
    #LeaveTable thead th {
        background-color: #f8fafc;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
    }

    /* Thumbnails */
    .leave-thumb {
        width: 55px;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #dee2e6;
    }

    .leave-thumb:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    /* Status Badges */
    .status-pill {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-approved { background: #d1e7dd; color: #0f5132; }
    .status-pending { background: #fff3cd; color: #856404; }

    /* Fix DataTables Dropdown/Arrow Overlap */
    .dataTables_length select {
        padding-right: 35px !important;
        background-position: right 10px center !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        cursor: pointer;
    }

    .dataTables_filter input {
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        padding: 6px 12px;
    }

    .preview-img {
        max-width: 85vw;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 10px;
    }
</style>

<div class="main-content p-4">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title-text mb-0">Leave Applications</h3>
            <p class="text-muted small">Review and manage employee leave requests</p>
        </div>
    </div>

    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="LeaveTable">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Type & Message</th>
                        <th>Dates</th>
                        <th>Frequency</th>
                        <th>Proof</th>
                        <th>Status</th>
                        <th>Approved By</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaves as $leave)
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $leave->user->name }}</div>
                            <div class="smaller text-muted" style="font-size: 11px;">Applied: {{ \Carbon\Carbon::parse($leave->leave_date)->format('d M, Y') }}</div>
                        </td>
                        <td style="max-width: 200px;">
                            <span class="badge bg-light text-dark border mb-1" style="font-size: 10px;">{{ strtoupper($leave->type) }}</span>
                            <div class="small text-muted text-truncate" title="{{ $leave->message }}">{{ $leave->message }}</div>
                        </td>
                        <td class="small">
                            <div class="text-navy fw-bold">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}</div>
                        </td>
                        <td>
                            <span class="text-muted small text-capitalize">{{ str_replace('_', ' ', $leave->frequency) }}</span>
                        </td>
                        <td class="text-center">
                            @if($leave->photo) 
                                <img src="{{ asset('storage/leave/' . $leave->photo) }}" 
                                     class="leave-thumb shadow-sm" 
                                     onclick="openImage('{{ asset('storage/leave/' . $leave->photo) }}')">
                            @else
                                <span class="text-muted smaller">No Image</span>
                            @endIf
                        </td>
                        <td>
                            <span class="status-pill {{ $leave->status == 'approved' ? 'status-approved' : 'status-pending' }}">
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            {{ $leave->approved_by ?? '---' }}
                        </td>
                        <td>
                            <div class="d-flex justify-content-end">
                                @if($leave->status == 'pending')
                                    <form action="{{ route('admin.leave.approve', $leave->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                            <i class="fas fa-check me-1"></i> Approve
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-light rounded-pill px-3" disabled>
                                        <i class="fas fa-check-double me-1"></i> Finalized
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Image Preview Modal --}}
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content" style="background: rgba(0,0,0,0.85); border:none;">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center p-4">
                <img id="modalImage" src="" class="preview-img shadow-lg">
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#LeaveTable').DataTable({
        "ordering": true,  // Keep sorting enabled
        "order": [], // <---Tells DataTables NOT to do an initial sort
        "pageLength": 10,
        "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
        "language": {
            "lengthMenu": "Show _MENU_",
            "search": "_INPUT_",
            "searchPlaceholder": "Search applications..."
        }
    });
});

function openImage(src){
    document.getElementById('modalImage').src = src;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
@endsection