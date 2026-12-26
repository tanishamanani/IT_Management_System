@extends('user.layout.app')

@section('styles')
<style>
    :root {
        --tech-cyan: #38bdf8;
        --tech-navy: #0f172a;
    }

    /* Standard Glass Card */
    .ticket-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    /* Dark Management Card */
    .bg-navy {
        background-color: var(--tech-navy) !important;
        color: #ffffff !important;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .detail-label {
        font-size: 0.7rem;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .detail-value {
        color: var(--tech-navy);
        font-weight: 600;
        margin-bottom: 1rem;
    }

    /* Step Timeline Styling */
    .process-step {
        border-left: 2px dashed var(--tech-cyan);
        padding-left: 25px;
        position: relative;
        padding-bottom: 25px;
    }

    .process-step::before {
        content: '';
        position: absolute;
        left: -9px;
        top: 0;
        width: 16px;
        height: 16px;
        background: var(--tech-cyan);
        border-radius: 50%;
        border: 3px solid var(--tech-navy); /* Matches the dark card bg */
    }

    .process-step h6 {
        color: var(--tech-cyan) !important;
        font-weight: 700;
    }

    .process-step p {
        color: #cbd5e1 !important; /* Light grayish text for readability */
        font-size: 0.85rem;
    }

    .text-cyan {
        color: var(--tech-cyan) !important;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="welcome-banner mb-5" style="background: var(--tech-navy); padding: 2rem; border-radius: 24px; color: white;">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="welcome-avatar" style="background: var(--tech-cyan); width: 50px; height: 50px; border-radius: 12px; display: grid; place-items: center; color: white;">
                    <i class="bi bi-search"></i>
                </div>
                <div>
                    <h2 class="mb-0 fw-bold text-white">Ticket Tracking</h2>
                    <p class="mb-0 opacity-75 small">Reference ID: #TK-{{ $ticket->id }}</p>
                </div>
            </div>
            <div class="d-none d-md-block">
                <span class="status-badge bg-info text-white shadow-sm">
                    {{ strtoupper($ticket->status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ticket-card mb-4 border-top border-4 border-info">
                <h5 class="text-info fw-bold mb-4">Submission Details</h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <p class="detail-label">Full Name</p>
                        <p class="detail-value">{{ $ticket->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="detail-label">Email Address</p>
                        <p class="detail-value">{{ $ticket->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="detail-label">Phone Number</p>
                        <p class="detail-value">{{ $ticket->phone_no }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="detail-label">Support Category</p>
                        <p class="detail-value"><span class="badge bg-dark">{{ $ticket->support_type }}</span></p>
                    </div>
                </div>

                <hr class="my-4 opacity-25">

                <div class="mb-4">
                    <p class="detail-label text-info">Issue Description</p>
                    <p class="detail-value" style="font-weight: 400;">{{ $ticket->issue_decription }}</p>
                </div>

                @if($ticket->new_feature_description)
                <div class="mb-4 p-3 bg-light rounded-4 border-start border-4 border-info">
                    <p class="detail-label">Requested Feature Details</p>
                    <p class="detail-value mb-0" style="font-weight: 400;">{{ $ticket->new_feature_description }}</p>
                </div>
                @endif

                @if($ticket->image)
                <div class="mt-4">
                    <p class="detail-label">Attached Screenshot</p>
                    <img src="{{ asset('uploads/issues/' . $ticket->image) }}" class="img-fluid rounded-4 shadow-sm border" style="max-height: 400px;">
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ticket-card bg-navy h-100">
                <h5 class="text-cyan fw-bold mb-4">How we solve your issue</h5>
                
                <div class="process-step">
                    <h6>1. Ticket Received</h6>
                    <p>Your request is logged in our system and assigned to a technician for initial triage.</p>
                </div>

                <div class="process-step">
                    <h6>2. Technical Review</h6>
                    <p>Our engineers analyze the issue description and any screenshots provided to reproduce the bug.</p>
                </div>

                <div class="process-step">
                    <h6>3. Resolution Phase</h6>
                    <p>We implement a fix or develop the requested feature in our secure development environment.</p>
                </div>

                <div class="process-step border-0">
                    <h6>4. Quality Assurance</h6>
                    <p>The solution is tested against our standards before being deployed. You'll receive an email once complete!</p>
                </div>

                <div class="mt-2 p-3 rounded-4" style="background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.2);">
                    <small class="d-block text-cyan fw-bold mb-1">Response Guarantee</small>
                    <p class="small mb-0 text-white opacity-75">We aim to respond to all technical queries within 24 hours.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection