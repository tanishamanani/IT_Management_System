@extends('user.layout.app')

@section('title', 'Hiring Process | IT Management System')

@section('content')
<main id="main">
    <section class="py-5" style="background: #f1f5f9; min-height: 100vh;">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold" style="color: #0f172a;">Our Hiring Journey</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Transparency is key to our recruitment. Here is how we move from your initial application to welcoming you to the TechSys team.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 30px; background: white;">
                        
                        <div class="d-flex mb-5 position-relative">
                            <div class="flex-shrink-0" style="z-index: 2;">
                                <span class="badge rounded-circle p-3 bg-warning text-dark shadow-sm">
                                    <i class="bi bi-hourglass-split fs-4"></i>
                                </span>
                            </div>
                            <div class="ms-4">
                                <h5 class="fw-bold mb-1">1. Application Received</h5>
                                <span class="badge bg-warning text-dark mb-2 small px-3">Status: Pending</span>
                                <p class="text-muted small">Your profile enters our system. Our HR team reviews your technical stack and experience against the job requirements. This usually takes 3-5 business days.</p>
                            </div>
                            <div class="timeline-line"></div>
                        </div>

                        <div class="d-flex mb-5 position-relative">
                            <div class="flex-shrink-0" style="z-index: 2;">
                                <span class="badge rounded-circle p-3 bg-info text-white shadow-sm">
                                    <i class="bi bi-people fs-4"></i>
                                </span>
                            </div>
                            <div class="ms-4">
                                <h5 class="fw-bold mb-1">2. Technical & Culture Fit</h5>
                                <span class="badge bg-info text-white mb-2 small px-3">Status: Interview</span>
                                <p class="text-muted small">Shortlisted candidates are invited for a 1-on-1 session. We discuss your projects, problem-solving approach, and how you align with our company values.</p>
                            </div>
                            <div class="timeline-line"></div>
                        </div>

                        <div class="d-flex mb-5 position-relative">
                            <div class="flex-shrink-0" style="z-index: 2;">
                                <span class="badge rounded-circle p-3 bg-secondary text-white shadow-sm">
                                    <i class="bi bi-code-square fs-4"></i>
                                </span>
                            </div>
                            <div class="ms-4">
                                <h5 class="fw-bold mb-1">3. Technical Skills Evaluation</h5>
                                 <span class="badge bg-secondary text-white mb-2 small px-3">Status: Onboarding</span>
                                <p class="text-muted small">We test your technical proficiency and equipment knowledge. You may be asked to debug code or solve a logic problem to evaluate your readiness for the TechSys environment.</p>
                            </div>
                            <div class="timeline-line"></div>
                        </div>

                        <div class="d-flex mb-0 position-relative">
                            <div class="flex-shrink-0" style="z-index: 2;">
                                <span class="badge rounded-circle p-3 bg-success text-white shadow-sm">
                                    <i class="bi bi-rocket-takeoff fs-4"></i>
                                </span>
                            </div>
                            <div class="ms-4">
                                <h5 class="fw-bold mb-1">4. Welcome to the Team</h5>
                               <span class="badge bg-success text-white mb-2 small px-3">Status: Selected</span>
                                <p class="text-muted small">Congratulations! You'll receive a formal offer letter detailing your role. We then guide you through documentation and equipment setup to officially start your journey.</p>
                            </div>
                        </div>

                        <div class="mt-5 p-4 rounded-4" style="background: #fff1f2; border: 1px solid #fecdd3;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-exclamation-octagon-fill text-danger me-2 fs-5"></i>
                                <h6 class="fw-bold mb-0 text-danger">Regarding Rejections</h6>
                            </div>
                            <p class="mb-0 small text-danger opacity-75">
                                If your status changes to <span class="badge bg-danger text-white mx-1">Reject</span>, it means we’ve decided to move forward with other candidates. We keep all resumes in our talent pool for 6 months for future openings.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    /* Timeline Vertical Line Connector */
    .timeline-line {
        position: absolute;
        left: 24px;
        top: 50px; /* Adjusted to start from bottom of icon */
        bottom: -50px; /* Adjusted to reach next icon */
        width: 2px;
        background: #e2e8f0;
        z-index: 1;
    }

    .badge.rounded-circle {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection