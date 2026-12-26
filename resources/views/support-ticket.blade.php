@extends('user.layout.app')

@section('title', 'Support Ticket | IT Management System')

@section('content')

<style>
    #support-portal {
        background: #f4f7fa;
        padding: 100px 0;
        font-family: 'Inter', sans-serif;
    }

    /* Support Header Sidebar */
    .support-sidebar {
        background: #0f172a; /* Deep Navy */
        color: white;
        border-radius: 24px;
        padding: 40px;
        height: 100%;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
    }

    .support-sidebar h2 {
        color: #38bdf8; /* Cyan */
        font-weight: 800;
        margin-bottom: 25px;
    }

    .help-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .help-card:hover {
        background: rgba(56, 189, 248, 0.1);
    }

    /* Main Ticket Card */
    .ticket-card {
        border: none !important;
        border-radius: 24px !important;
        background: #ffffff !important;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
    }

    /* Modern Styled Toggles for Support Type */
    .support-type-wrapper {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }

    .type-radio { display: none; }

    .type-label {
        flex: 1;
        text-align: center;
        padding: 15px;
        background: #f1f5f9;
        border: 2px solid transparent;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        color: #64748b;
        transition: 0.3s;
    }

    .type-radio:checked + .type-label {
        background: #ffffff;
        border-color: #38bdf8;
        color: #0ea5e9;
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.15);
    }

    .form-control {
        border: 2px solid #f1f5f9 !important;
        border-radius: 12px !important;
        padding: 12px 18px !important;
        transition: 0.3s !important;
    }

    .form-control:focus {
        border-color: #38bdf8 !important;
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


    /* 1. Define the Fly-In Animation */
@keyframes flyInUp {
    0% {
        opacity: 0;
        transform: translateY(50px); /* Start 50px below */
    }
    100% {
        opacity: 1;
        transform: translateY(0); /* End at original position */
    }
}

/* 2. Apply to the Side Panels */
.job-info-card, .support-sidebar {
    animation: flyInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

/* 3. Apply to the Main Form with a tiny delay for a "staggered" look */
.apply-card, .ticket-card {
    animation: flyInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
    opacity: 0; /* Keeps it hidden until animation starts */
}

/* 4. Add a hover lift effect for extra "Premium" feel */
.job-info-card:hover, .ticket-card:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
}
</style>

<section id="support-portal">
    <div class="container">
        <div class="row g-5">
            
            <div class="col-lg-5">
                <div class="support-sidebar">
                    <h2>How can we help?</h2>
                    <p class="text-white-50 mb-5">Our technical team is ready to assist you. Submit a ticket and we will get back to you within 24 hours.</p>

                    <div class="help-card">
                        <h6 class="text-info fw-bold mb-1"><i class="bi bi-lightning-charge-fill me-2"></i>New Feature?</h6>
                        <small class="text-white-50">Tell us what you'd like to see in the next update.</small>
                    </div>

                    <div class="help-card">
                        <h6 class="text-danger fw-bold mb-1"><i class="bi bi-bug-fill me-2"></i>Reporting an Issue?</h6>
                        <small class="text-white-50">Please include a screenshot of the error if possible.</small>
                    </div>

                    <div class="mt-5 p-4 bg-white bg-opacity-10 rounded-4">
                        <p class="mb-1 small fw-bold">Emergency Support:</p>
                        <p class="mb-0 text-info">support@techsys.com</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card ticket-card">
                    <h4 class="fw-bold mb-4">Open Support Ticket</h4>

                   {{-- Alert Messages --}}
                        @if(session()->has('success'))
                           
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                       @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                            <ul class="mb-0 me-auto">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ url('/support') }}" method="POST" enctype="multipart/form-data" id="ticketForm">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase">Your Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter name" value="{{ old('name') }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold small text-uppercase">Mobile Number</label>
                                <input type="number" name="phone_no" class="form-control" placeholder="e.g. 9876543210" value="{{ old('phone_no') }}" required>
                            </div>

                            <div class="col-12 mb-2">
                                <label class="form-label fw-bold small text-uppercase">Request Type</label>
                                <div class="support-type-wrapper">
                                    <input type="radio" name="support_type" value="new_feature" id="newFeature" class="type-radio">
                                    <label class="type-label" for="newFeature">New Feature</label>

                                    <input type="radio" name="support_type" value="issue" id="issue" class="type-radio">
                                    <label class="type-label" for="issue">Report Issue</label>
                                </div>
                            </div>

                            <div id="newFeatureBox" class="col-12 mb-4" style="display:none;">
                                <label class="form-label fw-bold small text-uppercase">Feature Details</label>
                                <textarea name="new_feature_description" class="form-control" rows="4" placeholder="Describe the feature you need..." value="{{ old('new_feature_description') }}"></textarea>
                            </div>

                            <div id="issueBox" class="col-12 mb-4" style="display:none;">
                                <label class="form-label fw-bold small text-uppercase">Issue Details</label>
                                <textarea name="issue_decription" class="form-control" rows="4" placeholder="Describe the problem you are facing..." value="{{ old('issue_decription') }}"></textarea>
                            </div>

                            <div id="issueImageBox" class="col-12 mb-5" style="display:none;">
                                <label class="form-label fw-bold small text-uppercase">Attachment (Screenshot) (Optinal)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="text-muted mt-1 d-block">Upload a clear image of the error message.</small>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="submit-btn w-100" id="btnSubmit">
                                    Launch Ticket <i class="bi bi-rocket-takeoff-fill ms-2"></i>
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
$(document).ready(function () {
    function toggleSupportBoxes() {
        const selected = $('input[name="support_type"]:checked').val();
        
        if (selected === 'issue') {
            $('#issueBox, #issueImageBox').fadeIn();
            $('#newFeatureBox').hide();
        } else if (selected === 'new_feature') {
            $('#newFeatureBox').fadeIn();
            $('#issueBox, #issueImageBox').hide();
        }
    }

    $('input[name="support_type"]').change(function () {
        toggleSupportBoxes();
    });

    $('#ticketForm').on('submit', function() {
        $('#btnSubmit').html('<span class="spinner-border spinner-border-sm me-2"></span> Sending Ticket...').prop('disabled', true);
    });
});
</script>

@endsection