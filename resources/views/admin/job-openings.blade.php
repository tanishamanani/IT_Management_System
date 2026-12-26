@extends('admin.layout.app')

@section('content')

<style>
    .main-content {
        background: #f1f5f9 !important;
        min-height: 100vh;
        padding: 60px 0;
        font-family: 'Inter', sans-serif;
    }

    /* Modern Horizontal Card */
    .job-card {
        border: none !important;
        border-radius: 24px !important;
        background: #ffffff !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.1) !important;
        overflow: hidden;
        border: 1px solid rgba(56, 189, 248, 0.2) !important;
    }

    .card-header-tech {
        background: #0f172a !important; 
        padding: 2.5rem !important;
        position: relative;
    }

    .card-header-tech h3 {
        color: #38bdf8 !important; /* Cyan Title */
        font-weight: 800 !important;
        letter-spacing: -0.5px;
    }

    .card-header-tech p {
        color: rgba(255,255,255,0.6) !important;
    }

    /* Layout Spacing */
    .form-label {
        font-weight: 700;
        color: #334155;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }

    .form-control, .form-select {
        border: 2px solid #f1f5f9 !important;
        border-radius: 14px !important;
        padding: 14px !important;
        background: #f8fafc !important;
        transition: all 0.3s ease !important;
    }

    .form-control:focus, .form-select:focus {
        background: #ffffff !important;
        border-color: #38bdf8 !important;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1) !important;
    }

    /* Horizontal Job Type Selector */
    .job-type-wrapper {
        display: flex;
        gap: 10px;
    }

    .type-radio {
        display: none;
    }

    .type-label {
        flex: 1;
        padding: 12px;
        text-align: center;
        background: #f1f5f9;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        color: #64748b;
        border: 2px solid transparent;
        transition: 0.3s;
    }

    .type-radio:checked + .type-label {
        background: #ffffff;
        border-color: #38bdf8;
        color: #0ea5e9;
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.1);
    }

    /* Professional Button */
    .btn-submit-tech {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 15px !important;
        padding: 18px !important;
        font-weight: 800 !important;
        font-size: 1rem;
        transition: all 0.4s ease !important;
    }

    .btn-submit-tech:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(56, 189, 248, 0.4) !important;
        background: #38bdf8 !important;
    }
</style>

<div class="main-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">

                <div class="card job-card">
                    <div class="card-header-tech text-center">
                        <h3 class="mb-0">{{ isset($job) ? 'UPDATE JOB POSTING' : 'CREATE NEW VACANCY' }}</h3>
                        <p class="mb-0">Configure the technical details for the hiring process.</p>
                    </div>

                    <div class="card-body p-4 p-lg-5">
                        <form id="jobForm" action="{{ isset($job) ? url('/job/'.$job->id) : url('/jobs') }}" method="POST">
                            @csrf
                            @if(isset($job)) @method('PUT') @endif

                            <div class="row g-4">
                                <div class="col-md-8">
                                    <label class="form-label">Position Title</label>
                                    <input type="text" name="title" class="form-control" 
                                           value="{{ old('title', $job->title ?? '') }}" 
                                           placeholder="e.g. Senior Network Engineer" required>
                                </div>

                                <div class="col-md-4">
                                  <label class="form-label fw-bold">Job Category (optional)</label>


                                @if(Auth::user()->role == 3) 
                                    {{-- ADMIN VIEW: Can type a new category or pick an existing one --}}
                                    <input type="text" name="category" list="categoryList" class="form-control" placeholder="Type to add new or select...">
                                    <datalist id="categoryList">
                                        @foreach($existingCategories as $cat)
                                            <option value="{{ $cat }}">
                                        @endforeach
                                    </datalist>
                                    <small class="text-info">Admin Privilege: You can create new categories by typing them.</small>
                                @else
                                    {{-- HR VIEW: Can only select from what the Admin has already used --}}
                                    <select name="category" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        @foreach($existingCategories as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Selection restricted to Admin-approved categories.</small>
                                @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Employment Type</label>
                                    <div class="job-type-wrapper">
                                        <input type="radio" name="job_type" id="ft" value="Full Time" class="type-radio"
                                               {{ (old('job_type', $job->job_type ?? 'Full Time') == 'Full Time') ? 'checked' : '' }}>
                                        <label for="ft" class="type-label">Full Time</label>

                                        <input type="radio" name="job_type" id="pt" value="Part Time" class="type-radio"
                                               {{ (old('job_type', $job->job_type ?? '') == 'Part Time') ? 'checked' : '' }}>
                                        <label for="pt" class="type-label">Part Time</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Number of Vacancies</label>
                                    <input type="number" name="positions" class="form-control" 
                                           min="1" value="{{ old('positions', $job->positions ?? '') }}" 
                                           placeholder="e.g. 5" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Role Description & Requirements</label>
                                    <textarea name="description" rows="6" class="form-control" 
                                              placeholder="What are the key responsibilities?..." required>{{ old('description', $job->description ?? '') }}</textarea>
                                </div>

                                <div class="col-md-4 ms-auto mt-5">
                                    <button type="submit" class="btn-submit-tech w-100 shadow">
                                        {{ isset($job) ? 'UPDATE POST' : 'PUBLISH NOW' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $('#jobForm').on('submit', function () {
            const btn = $(this).find('.btn-submit-tech');
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span> PROCESSING...')
               .prop('disabled', true);
        });
    });
</script>

@endsection