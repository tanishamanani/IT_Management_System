@extends('user.layout.app')

@section('title', 'About Us | IT Management System')

@section('styles')
<style>

/* ABOUT SECTION */
.about-section {
    position: relative;
    padding: 100px 0;
    background: #ffffff;
    overflow: hidden;
}

.about-bg .glow {
    position: absolute;
    width: 420px;
    height: 420px;
    filter: blur(120px);
    opacity: 0.25;
}

.about-bg .cyan {
    background: #22d3ee;
    top: -120px;
    left: -120px;
}

.about-bg .teal {
    background: #14b8a6;
    bottom: -120px;
    right: -120px;
}

/* TITLES */
.section-title {
    font-size: 2.6rem;
    font-weight: 900;
    color: #0f172a;
}

.section-subtitle {
    max-width: 700px;
    margin: auto;
    color: #475569;
}

/* IMAGE */
.about-image {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(0,0,0,0.15);
}

.about-image img {
    width: 100%;
    display: block;
}

.image-badge {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(12px);
    border-radius: 12px;
    padding: 10px 14px;
    display: flex;
    gap: 10px;
    align-items: center;
}

/* GLASS CARD */
.glass-card {
    background: rgba(187, 198, 197, 0.62);
    backdrop-filter: blur(18px);
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.1);
}

/* FEATURES */
.feature-item {
    display: flex;
    gap: 12px;
}

.feature-item i {
    font-size: 1.5rem;
    color: #06b6d4;
}

/* METRICS */
.metrics {
    display: flex;
    gap: 25px;
    align-items: center;
}

.metrics strong {
    font-size: 1.3rem;
}

.metrics span {
    font-size: 0.85rem;
    color: #64748b;
}

.metrics .divider {
    width: 1px;
    height: 30px;
    background: #cbd5e1;
}

/* ACTIONS */
.actions {
    display: flex;
    align-items: center;
    gap: 28px;
    flex-wrap: wrap;
}

/* PRIMARY BUTTON */
.btn-feature {
    background: linear-gradient(135deg, #06b6d4, #22d3ee);
    color: #ffffff;
    padding: 12px 28px;
    border-radius: 999px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 12px 30px rgba(6,182,212,0.35);
    transition: all 0.35s ease;
}

.btn-feature:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 45px rgba(6,182,212,0.45);
    color: #853e3eff;
}

/* BLUE TEXT LINK */
.link-techsys {
    color: #0284c7; /* clean blue */
    font-weight: 600;
    text-decoration: none;
    position: relative;
    transition: color 0.25s ease;
}

.link-techsys::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 2px;
    background: #0284c7;
    transition: width 0.3s ease;
}

.link-techsys:hover {
    color: #0369a1;
}

.link-techsys:hover::after {
    width: 100%;
}

/* FEATURE DOTTED BOX */
.feature-glow-box {
    padding: 18px;
    border-radius: 16px;
    border: 2px dotted rgba(6,182,212,0.25);
    transition: all 0.35s ease;
    background: transparent;
    position: relative;
}

/* Icon */
.feature-item i {
    font-size: 1.6rem;
    color: #06b6d4;
}

/* Text */
.feature-item h6 {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}

.feature-item p {
    font-size: 0.9rem;
    color: #475569;
    margin-bottom: 0;
}

/* HOVER EFFECT – LIGHT UP */
.feature-glow-box:hover {
    border-color: #06b6d4;
    box-shadow:
        0 0 0 1px rgba(6,182,212,0.4),
        0 0 25px rgba(6,182,212,0.35);
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(12px);
}

/* Smooth cursor feel */
.feature-glow-box:hover .feature-item i {
    transform: scale(1.08);
    transition: transform 0.3s ease;
}


</style>
@endsection

@section('content')

<section id="about" class="about-section">

  <!-- Background accents -->
  <div class="about-bg">
    <span class="glow cyan"></span>
    <span class="glow teal"></span>
  </div>

  <!-- Section Title -->
  <div class="container text-center mb-5" data-aos="fade-up">
    <h2 class="section-title">About TechSys</h2>
    <p class="section-subtitle">
      A unified IT Management System built to simplify hiring, HR operations,
      and support workflows in one secure platform.
    </p>
  </div>

  <div class="container" data-aos="fade-up">
    <div class="row align-items-center g-5">

      <!-- IMAGE -->
      <div class="col-lg-5 order-lg-2" data-aos="fade-left">
        <div class="about-image">
          <img src="assets/img/about/about-portrait-7.webp" alt="TechSys Platform">

          <div class="image-badge">
            <i class="bi bi-graph-up-arrow"></i>
            <div>
              <strong>Scalable & Efficient</strong>
              <small>Grows with your organization</small>
            </div>
          </div>
        </div>
      </div>

      <!-- CONTENT -->
      <div class="col-lg-7 order-lg-1" data-aos="fade-right">
        <div class="about-card glass-card">

          <span class="kicker">
            <i class="bi bi-stars"></i> Our Platform
          </span>

          <h3 class="about-heading">
            One Unified System for IT & Hiring Management
          </h3>

          <p class="lead-text">
            TechSys centralizes recruitment, HRMS, and IT support into a single
            intelligent platform designed for modern organizations.
          </p>

          <p class="muted-text">
            From candidate tracking to ticket resolution, TechSys ensures
            transparency, automation, and smooth collaboration across teams.
          </p>

          <!-- FEATURES -->
        <div class="feature-list row gy-3 mt-3">

    <div class="col-md-6">
        <div class="feature-glow-box">
            <div class="feature-item d-flex align-items-start gap-2">
                <i class="bi bi-shield-check"></i>
                <div>
                    <h6>Secure & Reliable</h6>
                    <p>
                        Ensures safe data handling, role-based access, and dependable system performance.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="feature-glow-box">
            <div class="feature-item d-flex align-items-start gap-2">
                <i class="bi bi-palette2"></i>
                <div>
                    <h6>User-Friendly Interface</h6>
                    <p>
                        Designed for ease of use, allowing HR teams and IT staff to work efficiently.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>


          <!-- METRICS -->
          <div class="metrics mt-4">
            <div>
              <strong>24/7</strong>
              <span>Support</span>
            </div>
            <div class="divider"></div>
            <div>
              <strong>100%</strong>
              <span>Centralized</span>
            </div>
            <div class="divider"></div>
            <div>
              <strong>Smart</strong>
              <span>Automation</span>
            </div>
          </div>

          <!-- ACTIONS -->
          <div class="actions mt-4">
    <a href="#" class="btn btn-feature">
        <i class="bi bi-grid-1x2-fill me-1"></i> Explore Features
    </a>

    <a href="{{ url('/job-process') }}" class="link-techsys">
        Learn how Hiring works →
    </a>
</div>

        </div>
      </div>

    </div>
  </div>

</section>

@endsection
