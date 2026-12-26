@extends('user.layout.app')

@section('title', 'Apply for ' . $job->title . ' | IT Management System')

@section('content')

<style>
    #career-apply {
        background: #f4f7fa;
        padding: 100px 0;
        font-family: 'Inter', sans-serif;
    }

    /* Info Sidebar Card */
    .job-info-card {
        background: #0f172a; /* Deep Navy */
        color: white;
        border-radius: 20px;
        padding: 40px;
        height: 100%;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
    }

    .job-info-card h2 {
        color: #38bdf8; /* Cyan */
        font-weight: 800;
        margin-bottom: 20px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
    }

    /* Main Application Card */
    .apply-card {
        border: none !important;
        border-radius: 20px !important;
        background: #ffffff !important;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
    }

    .form-label {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.9rem;
    }

    .form-control {
        border: 2px solid #f1f5f9 !important;
        border-radius: 12px !important;
        padding: 12px 18px !important;
        transition: all 0.3s ease !important;
    }

    .form-control:focus {
        border-color: #38bdf8 !important;
        background: #fff !important;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1) !important;
    }

    .submit-btn {
        background: #0f172a !important;
        color: white !important;
        border: none !important;
        border-radius: 12px !important;
        padding: 16px !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.4s !important;
    }

    .submit-btn:hover {
        background: #38bdf8 !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3) !important;
    }

    .section-tag {
        color: #38bdf8;
        font-weight: 800;
        font-size: 0.8rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
    }
</style>

<section id="career-apply">
    <div class="container">
        <div class="row g-5">
            
            <div class="col-lg-5" data-aos="fade-right">
                <div class="job-info-card">
                    <span class="section-tag">Application for</span>
                    <h2>{{ $job->title }}</h2>
                    <p class="text-white-50 mb-5">{{ Str::limit($job->description, 200) }}</p>

                    <div class="info-item">
                        <i class="bi bi-clock-fill text-info fs-4"></i>
                        <div>
                            <div class="small text-white-50">Job Type</div>
                            <div class="fw-bold">{{ $job->job_type ?? 'Full Time' }}</div>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="bi bi-geo-alt-fill text-info fs-4"></i>
                        <div>
                            <div class="small text-white-50">Location</div>
                            <div class="fw-bold">Electronic City, Bengaluru, Karnataka, India</div>
                        </div>
                    </div>

                    <div class="mt-5 p-4 border border-secondary rounded-4 border-opacity-25">
                        <small class="text-white-50 d-block mb-2 italic">Need help?</small>
                        <p class="mb-0 small">Contact our HR department at careers@techsys.com if you face issues with the form.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="card apply-card">
                    <h4 class="fw-bold mb-4">Complete Your Application</h4>

                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('career.store') }}" method="POST" enctype="multipart/form-data" id="applyForm">
                        @csrf
                        <input type="hidden" name="job_id" value="{{ $job->id }}">
                        {{-- Added hidden category to match your store logic --}}
                        <input type="hidden" name="category" value="{{ $job->category }}">

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Full Name</label>
                                {{-- Fetches name from Auth user --}}
                                <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ old('name', Auth::user()->name) }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email Address</label>
                                {{-- Fetches email from Auth user --}}
                                <input type="email" name="email" class="form-control" placeholder="john@example.com" value="{{ old('email', Auth::user()->email) }}" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label">Professional Headline</label>
                                <input type="text" name="content" class="form-control" placeholder="e.g. Senior Software Engineer with 5 years experience" value="{{ old('content') }}" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label">Cover Letter / Introduction</label>
                                <textarea name="description" rows="4" class="form-control" placeholder="Tell us why you're a great fit for this role..." required>{{ old('description') }}</textarea>
                            </div>

                            <div class="col-12 mb-5">
                                <label class="form-label">Upload Resume (PDF/DOCX)</label>
                                <div class="p-3 bg-light rounded-4 border-2 border-dashed text-center">
                                    <input type="file" name="resume" class="form-control bg-white" required>
                                    <small class="text-muted mt-2 d-block">Maximum file size: 5MB</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="submit-btn w-100" id="btnApply">
                                    Send Application <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $('#applyForm').on('submit', function() {
            $('#btnApply').html('<span class="spinner-border spinner-border-sm me-2"></span> Submitting...').prop('disabled', true);
        });
    });
</script>

@endsection