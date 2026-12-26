<section class="techsys-hero">
    <div class="bg-visuals">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <div class="container min-vh-100 d-flex align-items-center position-relative" style="z-index: 2;">
        <div class="row w-100 align-items-center">
            
            <div class="col-lg-8 text-start">
                <!--<div class="badge-modern mb-4 fly-left">
                    <span class="badge-text">v2.0 Intelligent Platform</span>
                </div>-->

                <h1 class="display-3 fw-bold text-dark-slate mb-4 fly-left">
                    Simplify <span>IT Support</span> <br>
                    & Hiring in One System
                </h1>

                <p class="lead text-secondary-slate mb-5 fly-left">
                    TechSys is a unified IT management system designed to help organizations manage support tickets, recruitment workflows, and internal operations with ease.
                </p>

                <div class="d-flex gap-3 fly-left">
                    <a href="{{ url('/contact') }}" class="btn-primary-custom">Contact Us</a>
                    <a href="{{ url('/support_show') }}" class="btn-secondary-custom">Raise a Ticket →</a>
                </div>
            </div>

            <div class="col-lg-4 d-flex flex-column align-items-end gap-4">
                <div class="expanding-card fly-right">
                    <div class="icon-box cyan"><i class="bi bi-lightning-charge"></i></div>
                    <div class="card-content">
                        <strong>Fast</strong><span>Ticket Handling</span>
                    </div>
                </div>

                <div class="expanding-card fly-right">
                    <div class="icon-box teal"><i class="bi bi-person-plus"></i></div>
                    <div class="card-content">
                        <strong>Smart</strong><span>Hiring Pipeline</span>
                    </div>
                </div>

                <div class="expanding-card fly-right">
                    <div class="icon-box indigo"><i class="bi bi-shield-lock"></i></div>
                    <div class="card-content">
                        <strong>Secure</strong><span>Centralized Data</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<script>
    // Use window.onload to ensure all CSS/Assets are ready
    window.onload = function() {
        const tl = gsap.timeline();

        // Ensure elements are visible before animating
        gsap.set(".fly-left, .fly-right", { visibility: "visible" });

        // Fly in from Left
        tl.from(".fly-left", { 
            x: -300,            // Distance from left
            opacity: 0, 
            duration: 1.2, 
            stagger: 0.15,
            ease: "power4.out" 
        });

        // Fly in from Right
        tl.from(".fly-right", { 
            x: 300,             // Distance from right
            opacity: 0, 
            duration: 1.2, 
            stagger: 0.15,
            ease: "back.out(1.2)" // Snappy overshoot
        }, "-=1"); // Overlap with left animation
    };
</script>