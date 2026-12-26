<!-- Why Choose Section -->
<section class="why-section py-5 position-relative">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title" style="color:#0f172a; font-weight:900; font-size:2.5rem;">
                Why Choose <span style="color:#22d3ee;">TechSys?</span>
            </h2>
            <p style="max-width:700px; margin:auto; color:#475569; font-size:1rem;">
                TechSys helps your organization streamline IT operations, HR, support tickets, and projects seamlessly—all from one smart platform.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <i class="bi bi-speedometer2 fs-2 mb-3" style="color:#6366f1;"></i>
                    <h5 class="mb-2">Fast & Efficient</h5>
                    <p>Handle IT support tickets and HR workflows faster with automated processes.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <i class="bi bi-people-fill fs-2 mb-3" style="color:#ec4899;"></i>
                    <h5 class="mb-2">Smart Hiring</h5>
                    <p>Manage job postings, applicant pipelines, and recruitment seamlessly.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <i class="bi bi-shield-lock-fill fs-2 mb-3" style="color:#22d3ee;"></i>
                    <h5 class="mb-2">Secure & Centralized</h5>
                    <p>All your IT operations and HR data secured and stored in one centralized dashboard.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <i class="bi bi-gear-fill fs-2 mb-3" style="color:#6366f1;"></i>
                    <h5 class="mb-2">Automation</h5>
                    <p>Reduce manual work with smart automation across tickets, projects, and HR tasks.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <i class="bi bi-bar-chart-line-fill fs-2 mb-3" style="color:#ec4899;"></i>
                    <h5 class="mb-2">Analytics</h5>
                    <p>Monitor performance, project progress, and team efficiency with dashboards.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <i class="bi bi-headset fs-2 mb-3" style="color:#22d3ee;"></i>
                    <h5 class="mb-2">24/7 Support</h5>
                    <p>Get assistance whenever you need it with TechSys integrated support system.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const section = document.querySelector('.why-section');
    // Select the title, the intro paragraph, and the cards
    const elementsToAnimate = section.querySelectorAll('.section-title, p, .why-card');

    const observerOptions = {
        threshold: 0.1 // Triggers when 10% of the section is visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                elementsToAnimate.forEach(el => {
                    el.classList.add('animate-in');
                });
                // Stop observing once the animation has triggered
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    observer.observe(section);
});
</script>