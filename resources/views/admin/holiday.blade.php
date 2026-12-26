@extends('admin.layout.app')

@section('title', 'Holiday Management')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    :root {
        --tech-cyan: #00bcd4;
        --tech-navy: #1e293b;
    }

    .main-content {
        background-color: #f8fafc;
    }

    /* Holiday Card Styling */
    .holiday-card {
        border: none;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease;
    }

    .holiday-card .card-header {
        background-color: var(--tech-navy) !important;
        border-radius: 15px 15px 0 0;
        padding: 1.2rem;
        border: none;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
    }

    .form-control:focus {
        border-color: var(--tech-cyan);
        box-shadow: 0 0 0 3px rgba(0, 188, 212, 0.1);
    }

    .submit-btn {
        background-color: var(--tech-cyan);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 12px;
        transition: all 0.3s;
        color: white;
    }

    .submit-btn:hover {
        background-color: #00acc1;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 188, 212, 0.2);
    }

    /* Table Container */
    .table-container {
        background: white;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid #e2e8f0;
    }

    #HolidayTable thead th {
        background-color: #f1f5f9;
        color: var(--tech-navy);
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        padding: 15px;
        border: none;
    }

    .badge-public { background: rgba(0, 188, 212, 0.1); color: var(--tech-cyan); }
    .badge-company { background: rgba(30, 41, 59, 0.1); color: var(--tech-navy); }

    /* Fix DataTables layout alignment */
    .dataTables_wrapper .row:first-child {
        margin-bottom: 20px;
    }

    /* Fix DataTables Length Menu Overlap */
.dataTables_length select {
    display: inline-block;
    width: auto;
    padding-right: 30px !important; /* Space for the arrow */
    margin: 0 8px;
    background-position: right 8px center; /* Positions the Bootstrap arrow correctly */
    border: 1px solid #e2e8f0;
}

/* Ensure the label and select stay on one line */
.dataTables_length label {
    display: flex;
    align-items: center;
    white-space: nowrap;
    color: var(--tech-navy);
    font-size: 13px;
}

/* Optional: Clean up the search input too */
.dataTables_filter input {
    margin-left: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 6px 12px;
}

/* Force DataTables Sorting Icons to show and be visible on Navy background */
#HolidayTable thead .sorting,
#HolidayTable thead .sorting_asc,
#HolidayTable thead .sorting_desc {
    cursor: pointer;
    position: relative;
    padding-right: 30px !important;
}

#HolidayTable thead .sorting:after,
#HolidayTable thead .sorting_asc:after,
#HolidayTable thead .sorting_desc:after {
    position: absolute;
    bottom: 15px;
    right: 10px;
    display: block;
    font-family: "Font Awesome 5 Free"; /* Ensure FontAwesome is used */
    font-weight: 900;
    font-size: 12px;
    color: var(--tech-cyan); /* Make icons stand out with your Tech Cyan */
    opacity: 0.5;
}

#HolidayTable thead .sorting:after { content: "\f0dc"; opacity: 0.2; } /* Unsorted icon */
#HolidayTable thead .sorting_asc:after { content: "\f0de"; opacity: 1; } /* Up arrow */
#HolidayTable thead .sorting_desc:after { content: "\f0dd"; opacity: 1; } /* Down arrow */

/* Prevent text wrapping in headers to keep icons aligned */
#HolidayTable thead th {
    white-space: nowrap;
}

</style>

<div class="main-content p-4">
    <div class="container-fluid">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7">
                <div class="card shadow-sm holiday-card">
                    <div class="card-header text-center">
                        <h5 class="mb-0 text-white">
                            <i class="fas fa-calendar-plus me-2"></i>
                            {{ isset($holiday) ? 'Update Holiday' : 'Add New Company Holiday' }}
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <form id="holidayForm" 
                              action="{{ isset($holiday) ? route('holidays.update', $holiday->id) : route('holidays.store') }}" 
                              method="POST">
                            @csrf
                            @if(isset($holiday)) @method('PUT') @endif

                            @if($errors->any())
                                <div class="alert alert-danger border-0 shadow-sm">
                                    <ul class="mb-0 small">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold text-navy small">Holiday Title</label>
                                <input type="text" name="title" class="form-control" 
                                       value="{{ $holiday->title ?? old('title') }}" 
                                       placeholder="e.g. New Year" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-navy small">Date</label>
                                    <input type="date" name="holiday_date" class="form-control" 
                                           value="{{ $holiday->holiday_date ?? old('holiday_date') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-navy small">Category</label>
                                    <select name="type" class="form-select" required>
                                        <option value="public" {{ (isset($holiday) && $holiday->type == 'public') ? 'selected' : '' }}>Public Holiday</option>
                                        <option value="company" {{ (isset($holiday) && $holiday->type == 'company') ? 'selected' : '' }}>Company Event</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-navy small">Description (Optional)</label>
                                <textarea name="description" rows="2" class="form-control" 
                                          placeholder="Short details about the holiday...">{{ $holiday->description ?? old('description') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn submit-btn">
                                    {{ isset($holiday) ? 'Update Records' : 'Save Holiday to Calendar' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="mb-4 text-start">
                    <h4 class="fw-bold text-navy">Corporate Holidays</h4>
                    <p class="text-muted small">Manage upcoming office closures and events.</p>
                </div>

                <div class="table-container shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="HolidayTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Holiday Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Logs</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($days as $day)
                                <tr>
                                    <td class="text-muted fw-bold" data-order="{{ $day->id }}">{{ $day->id }}</td>
                                    <td class="fw-bold text-navy">{{ $day->title }}</td>
                                    <td><i class="far fa-calendar-alt me-1 text-cyan"></i> {{ $day->holiday_date }}</td>
                                    <td>
                                        <span class="badge {{ $day->type == 'public' ? 'badge-public' : 'badge-company' }} px-3 py-2">
                                            {{ strtoupper($day->type) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted text-truncate" style="max-width: 200px;">{{ $day->description }}</td>
                                    <td>
                                        <div class="smaller text-muted" style="font-size: 11px;">
                                            <i class="fas fa-plus-circle me-1"></i> {{ $day->created_at }}<br>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ url('/holiday/'.$day->id.'/edit') }}"
                                               class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                                                    onclick="deleteHoliday({{ $day->id }}, this)">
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
        // Destroy instance if it exists to avoid re-init errors
        if ($.fn.DataTable.isDataTable('#HolidayTable')) {
            $('#HolidayTable').DataTable().destroy();
        }

        // DataTables with TechSys Styling and Numeric/Date Sorting
        $('#HolidayTable').DataTable({
            "order": [[0, "desc"]],
            "columnDefs": [
                { "targets": 0, "type": "num" }, // ID column is numeric
                { "targets": 2, "type": "date" } // Date column is a date
            ],
            "pageLength": 10,
            "dom": '<"row mb-3"<"col-sm-12 col-md-6 d-flex align-items-center"l><"col-sm-12 col-md-6 d-flex justify-content-md-end"f>>rt<"row mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            "language": {
                "lengthMenu": "Show _MENU_",
                "search": "_INPUT_",
                "searchPlaceholder": "Search..."
            }
        });

        // Form Submit Logic
        $('#holidayForm').on('submit', function (e) {
            if (this.checkValidity()) {
                $('.submit-btn')
                    .html('<span class="spinner-border spinner-border-sm" role="status"></span> Updating Calendar...')
                    .prop('disabled', true);
            }
        });

        // Auto-hide alerts
        setTimeout(() => { $('.alert').fadeOut('slow'); }, 4000);
    });

    // Delete Logic
    function deleteHoliday(holidayID, btn) {
        if(!confirm('Are you sure you want to remove this holiday from the system?')) return;

        axios.delete(`{{ url('holiday_delete') }}/${holidayID}`, {
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        })
        .then(response => {
            if(response.data.status === 1){
                $(btn).closest('tr').fadeOut(500, function() { $(this).remove(); });
            } else {
                alert("Error: " + response.data.message);
            }
        })
        .catch(error => {
            console.error('Delete Error:', error);
            alert('Could not delete record.');
        });
    }
</script>
@endsection