<footer id="footer" class="footer position-relative">

<style>
/* ================= FOOTER – ANIMATED TECH GLASS ================= */
.footer {
    position: relative;
    /* Animated Gradient Background */
    background: linear-gradient(270deg, #0f172a, #1e293b, #0f172a);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    
    backdrop-filter: blur(20px);
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #ffffff !important;
    padding: 5rem 0 0;
    font-family: 'Inter', sans-serif;
    overflow: hidden; /* Keeps the floating orbs inside */
}

/* THE MOVING ORBS (The "Something Extra") */
.footer::before, .footer::after {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, rgba(56, 189, 248, 0) 70%);
    z-index: 0;
    animation: floatOrbs 20s infinite alternate;
}

.footer::before { top: -100px; left: -100px; }
.footer::after { bottom: -50px; right: -50px; animation-delay: -10s; }

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes floatOrbs {
    from { transform: translate(0, 0); }
    to { transform: translate(50px, 100px); }
}

/* Ensure content stays above the animation */
.footer .container {
    position: relative;
    z-index: 1;
}

/* BRAND & SLOGAN */
.footer .sitename {
    font-weight: 600;
    font-size: 1.8rem;
    letter-spacing: -1px;
    color: #ffffff !important;
    transition: 0.3s;
}

.footer .sitename:hover {
    color: #38bdf8 !important;
    cursor: pointer;
}

.footer .tagline {
    color: #23a7d7 !important; 
    font-size: 1.1rem;
    font-weight: 500;
    font-style: italic;
    margin-top: 0.5rem;
}

.footer .tagline:hover{
    color: #182987 !important;
    cursor: pointer;
}

/* SOCIAL ICONS */
.footer .social-links a {
    background: rgba(255, 255, 255, 0.05);
    color: #ffffff !important;
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin-right: 10px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
}

.footer .social-links a:hover {
    background: #38bdf8; 
    color: #ffffff !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(56, 189, 248, 0.2);
}

/* FOOTER HEADINGS */
.footer-links-grid h5,
.footer-cta h5 {
    color: #ffffff !important;
    font-weight: 700 !important;
    font-size: 1rem !important;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 1.5rem !important;
}

/* FOOTER LINKS */
.footer-links-grid ul li a {
    color: #94a3b8 !important;
    font-size: 0.95rem !important;
    margin-bottom: 0.8rem;
    display: block;
    text-decoration: none;
    transition: all 0.25s ease;
}

.footer-links-grid ul li a:hover {
    color: #38bdf8 !important;
    transform: translateX(5px);
}

/* CTA BUTTON */
.footer-cta .btn {
    background: linear-gradient(135deg, #0ea5e9, #2563eb);
    color: #ffffff !important;
    border-radius: 8px;
    padding: 0.8rem 1.5rem;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    width: 100%;
    transition: all 0.3s ease;
}

.footer-cta .btn:hover {
    background: linear-gradient(135deg, #15526e, #0e3ea5);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
}

/* FOOTER BOTTOM - THE DARKER STRIP */
.footer-bottom {
    background: rgba(2, 6, 23, 0.9); /* Darker solid-feeling base */
    margin-top: 4rem;
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255,255,255,0.05);
    position: relative;
    z-index: 2;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.footer-bottom-content p {
    color: #64748b !important;
    font-size: 0.85rem;
    margin-bottom: 0;
}

.footer-bottom-content a {
    color: #38bdf8 !important;
    text-decoration: none;
    font-weight: 500;
}

/* SCROLL TOP */
#scroll-top {
    background: #38bdf8;
    color: #ffffff !important;
    box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
}

#scroll-top:hover{
  cursor: pointer;
  background: #095370;
  color: #ffffff !important;
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
}
</style>

<div class="container">
  <div class="row gy-5">

    <div class="col-lg-4">
      <a href="{{ url('/') }}" class="d-flex align-items-center mb-3 text-decoration-none">
        <img src="{{ asset('assets/img/TS_logo_6.png') }}" style="height:50px;margin-right:12px;">
        <span class="sitename">TechSys</span>
      </a>
      <p class="tagline">From hiring to helpdesk, one platform.</p>

      <div class="social-links mt-4">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
        <a href="#"><i class="bi bi-twitter-x"></i></a>
      </div>
    </div>

    <div class="col-lg-6 footer-links-grid">
      <div class="row">
        <div class="col-6 col-md-4">
          <h5>Company</h5>
          <ul class="list-unstyled">
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('careers.jobs') }}">Careers</a></li>
          </ul>
        </div>

        <div class="col-6 col-md-4">
          <h5>Services</h5>
          <ul class="list-unstyled">
            <li><a href="{{ route('contact') }}">IT Support</a></li>
            <li><a href="{{ route('support.show') }}">Ticket System</a></li>
          </ul>
        </div>

        <div class="col-6 col-md-4">
          <h5>Support</h5>
          <ul class="list-unstyled">
            <li><a href="{{ route('contact') }}">Help Center</a></li>
            <li><a href="#">Privacy Policy</a></li>
           
          </ul>
        </div>
      </div>
    </div>

    <div class="col-lg-2 footer-cta">
      <h5>Contact</h5>
      <a href="{{ route('contact') }}" class="btn shadow-sm">Get in Touch</a>
    </div>

  </div>
</div>

<div class="footer-bottom">
  <div class="container">
    <div class="footer-bottom-content">
      <p>© 2026 <strong>TechSys</strong>. All rights reserved.</p>
      <p class="credits small">
        Developed by <a href="{{ route('home') }}">TechSys Solutions</a>
      </p>
    </div>
  </div>
</div>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
  <i class="bi bi-arrow-up-short"></i>
</a>
</footer>