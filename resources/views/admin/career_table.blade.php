@extends('admin.layout.app')

@section('title', 'Career Applications')

@section('content')

{{-- External Resources --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
    /* Theme Colors */
    :root {
        --tech-cyan: #00bcd4;
        --tech-navy: #1e293b;
    }

    .main-content {
        background-color: #f8fafc;
        min-height: 100vh;
    }

    /* Container Styling */
    .table-container {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
    }

    .page-header h3 {
        color: var(--tech-navy);
        font-weight: 800;
        position: relative;
        display: inline-block;
    }

    .page-header h3::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 40px;
        height: 3px;
        background: var(--tech-cyan);
    }

    /* Table Design */
    #careerTable {
        border-collapse: separate;
        border-spacing: 0 8px;
        border: none;
    }

    #careerTable thead th {
        background-color: #f1f5f9;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        border: none;
        padding: 15px;
    }

    #careerTable tbody tr {
        background: #fff;
        transition: all 0.2s;
    }

    #careerTable tbody tr:hover {
        background: #fdfdfd;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    #careerTable td {
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        padding: 12px 15px;
        font-size: 13.5px;
        color: #475569;
    }

    /* Status Badges */
    .badge-tech {
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 11px;
    }

    /* Action Buttons Custom */
    .btn-tech {
        padding: 4px 10px;
        font-size: 12px;
        border-radius: 6px;
        font-weight: 500;
        transition: 0.2s;
    }
    
    .btn-view { background: #e0f7fa; color: #00838f; border: none; }
    .btn-view:hover { background: #b2ebf2; }
    
    .btn-dl { background: #f0f4ff; color: #3b82f6; border: none; }
    .btn-dl:hover { background: #dbeafe; }

    /* DataTables Overrides */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--tech-cyan) !important;
        border-color: var(--tech-cyan) !important;
        color: white !important;
        border-radius: 6px;
    }
</style>

<div class="main-content p-4">
    <div class="page-header mb-4 text-start">
        <h3>Career Applications</h3>
        <p class="text-muted small mb-0">Review and manage candidate submissions.</p>
    </div>

    <div class="table-container mx-auto">
        <table class="table align-middle" id="careerTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Candidate</th>
                    <th>Job Info</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <th>Log Info</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($careers as $career)
                <tr>
                    <td data-order="{{ $career->id }}">
    <span class="text-muted fw-bold">{{ $career->id }}</span>
</td>
                    <td>
                        <div class="fw-bold text-navy">{{ $career->name }}</div>
                        <div class="small text-muted">{{ $career->email }}</div>
                    </td>
                    <td>
                        <div class="badge bg-light-cyan text-cyan mb-1" style="background: rgba(0,188,212,0.1);">
                            {{ $career->job->title ?? 'General' }}
                        </div>
                        <div class="small text-truncate" style="max-width: 150px;" title="{{ $career->description }}">
                            {{ $career->description }}
                        </div>
                    </td>
                    <td>
                        @if($career->resume)
                            <div class="d-flex gap-1">
                                <a href="{{ asset('storage/' . $career->resume) }}" target="_blank" class="btn btn-tech btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ asset('storage/' . $career->resume) }}" download="Resume_{{ $career->name }}" class="btn btn-tech btn-dl">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        @else
                            <span class="text-muted smaller"><i class="fas fa-times-circle"></i> No File</span>
                        @endif
                    </td>
                    <td>
    @php
        // Convert to lowercase to prevent "Pending" vs "pending" mismatches
        $dbStatus = strtolower($career->status ?? 'pending');
        
        $statusStyle = [
            'pending'    => 'bg-warning text-dark',
            'interview'  => 'bg-info text-white',
            'onboarding' => 'bg-secondary text-white',
            'selected'   => 'bg-success text-white',
            'reject'     => 'bg-danger text-white',
        ];

        $currentClass = $statusStyle[$dbStatus] ?? 'bg-dark text-white';
    @endphp

    <span class="badge {{ $currentClass }} p-2 shadow-sm" style="font-size: 11px; min-width: 80px;">
        <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
        {{ strtoupper($dbStatus) }}
    </span>
</td>
                    <td>
                        <div class="smaller text-muted" style="font-size: 11px;">
                            <i class="fas fa-clock me-1"></i> {{ $career->entry_date }}<br>
                            <i class="fas fa-user me-1"></i> {{ $career->creator->name ?? 'System' }}
                        </div>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            {{-- Standard Actions --}}
                            <a href="{{ route('career.edit',['id' => $career->id]) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <button class="btn btn-sm btn-outline-danger" onclick="deleteCareer({{ $career->id }}, this)" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>

                            {{-- Dynamic Status Transitions --}}
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    Status
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    @if($career->status === 'pending')
                                    <li>
                                        <form action="{{ route('career.updateStatus', $career->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="interview">
                                            <button class="dropdown-item text-info"><i class="fas fa-microphone me-2"></i> Move to Interview</button>
                                        </form>
                                    </li>
                                    @endif

                                    @if($career->status === 'interview')
                                    <li>
                                        <form action="{{ route('career.updateStatus', $career->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="onboarding">
                                            <button class="dropdown-item text-secondary"><i class="fas fa-user-check me-2"></i> Start Onboarding</button>
                                        </form>
                                    </li>
                                    @endif

                                    @if($career->status === 'onboarding')
                                    <li>
                                        <form action="{{ route('career.updateStatus', $career->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="selected">
                                            <button class="dropdown-item text-success"><i class="fas fa-check-double me-2"></i> Confirm Selection</button>
                                        </form>
                                    </li>
                                    @endif

                                    @if($career->status !== 'selected' && $career->status !== 'reject')
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('career.updateStatus', $career->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="reject">
                                            <button class="dropdown-item text-danger"><i class="fas fa-ban me-2"></i> Reject Applicant</button>
                                        </form>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
{{-- Keep your existing JS exactly as is --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
$(document).ready(function() {
    $('#careerTable').DataTable({
        // 0 is the ID column. "desc" shows the newest IDs first.
        "order": [[0, "desc"]], 
        "columnDefs": [
            { "type": "num", "targets": 0 } // Ensures column 0 is sorted as a number
        ],
        "pageLength": 10,
        "language": {
            "search": "_INPUT_",
            "searchPlaceholder": "Search applications..."
        }
    });
});

function deleteCareer(careerID, btn) {
    if(!confirm('Are you sure you want to delete this Career Application?')) return;

    axios.delete(`{{ url('api/career_delete') }}/${careerID}`)
        .then(response => {
            alert(response.data.message);
            if(response.data.status === 1){
                btn.closest('tr').remove();
            }
        })
        .catch(error => {
            console.error(error);
            alert('Delete failed');
        });
}
</script>
@endsection