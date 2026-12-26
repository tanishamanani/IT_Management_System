@extends('admin.layout.app')

@section('title', 'Support Tickets')

@section('content')

{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
    :root {
        --tech-cyan: #00bcd4;
        --tech-navy: #1e293b;
    }

    /* Container Styling */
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
    #TicketTable thead th {
        background-color: #f8fafc;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
    }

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

    /* Thumbnails */
    .issue-thumb {
        width: 55px;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #dee2e6;
    }

    .issue-thumb:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    /* Professional Status Badges */
    .status-pill {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-review { background: #cff4fc; color: #087990; }
    .status-complete { background: #d1e7dd; color: #0f5132; }

    /* Modal Backdrop */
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
            <h3 class="page-title-text mb-0">Support Tickets</h3>
            <p class="text-muted small">Manage and track system inquiries</p>
        </div>
    </div>

    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="TicketTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Info</th>
                        <th>Type</th>
                        <th>Descriptions</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $tick)
                    <tr>
                        <td class="fw-bold text-muted">{{ $tick->id }}</td>
                        <td>
                            <div class="fw-bold text-navy">{{ $tick->name }}</div>
                            <div class="small text-muted">{{ $tick->email }}</div>
                            <div class="smaller text-muted" style="font-size: 10px;">{{ $tick->phone_no }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 10px;">
                                {{ str_replace('_', ' ', $tick->support_type) }}
                            </span>
                        </td>
                        <td style="max-width: 250px;">
                            @if($tick->issue_decription)
                                <div class="small mb-1"><strong>Issue:</strong> {{ $tick->issue_decription }}</div>
                            @endif
                            @if($tick->new_feature_description)
                                <div class="small"><strong>Feature:</strong> {{ $tick->new_feature_description }}</div>
                            @endif
                        </td>
                        <td>
                            @if($tick->image) 
                                <img src="{{ asset('uploads/issues/' . $tick->image) }}"
                                     alt="Ticket Image"
                                     class="issue-thumb"
                                     onclick="openImage('{{ asset('uploads/issues/' . $tick->image) }}')">
                            @else
                                <span class="text-muted small">No Image</span>
                            @endIf
                        </td>
                        <td>
                            @php
                                $s = strtolower($tick->status);
                                $class = ($s == 'pending') ? 'status-pending' : (($s == 'in_review') ? 'status-review' : 'status-complete');
                            @endphp
                            <span class="status-pill {{ $class }}">
                                {{ str_replace('_', ' ', $tick->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <form action="{{ route('ticket.updateStatus', $tick->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="In_review">
                                    <button class="btn btn-sm btn-outline-info rounded-pill px-3" {{ $tick->status !== 'Pending' ? 'disabled' : '' }}>
                                        <i class="fas fa-search me-1"></i> Review
                                    </button>
                                </form>

                                <form action="{{ route('ticket.updateStatus', $tick->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="Complete">
                                    <button class="btn btn-sm btn-outline-success rounded-pill px-3" {{ $tick->status !== 'In_review' ? 'disabled' : '' }}>
                                        <i class="fas fa-check-circle me-1"></i> Complete
                                    </button>
                                </form>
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
        <div class="modal-content" style="background: rgba(0,0,0,0.8); border:none;">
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
    $('#TicketTable').DataTable({
        "order": [[0, "desc"]],
        "pageLength": 10,
        "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
        "language": {
            "lengthMenu": "Show _MENU_",
            "search": "_INPUT_",
            "searchPlaceholder": "Search tickets..."
        }
    });
});

function openImage(src){
    document.getElementById('modalImage').src = src;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
@endsection