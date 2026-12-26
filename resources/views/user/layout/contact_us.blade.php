<section id="contact" style="background:#ffffff; padding:80px 0; color:#0f172a; overflow:hidden;">
    <div class="container text-center mb-5 contact-animate contact-header">
        <h1 class="display-5 fw-bold" style="color: #0f172a;">Get In Touch</h1>
        <p class="text-muted fs-5 mx-auto" style="max-width: 600px;">
            Have a question about our IT solutions or hiring process? We're here to help.
        </p>
    </div>

    <div class="container">
        <div class="row g-4 align-items-stretch">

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

            <div class="col-lg-4 contact-animate contact-info-box">
                <div class="h-100">
                    <h4 class="fw-bold mb-4 text-white">Contact Information</h4>
                    
                    <div class="mb-4 d-flex align-items-start">
                        <i class="bi bi-geo-alt-fill me-3 fs-5"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Our Headquarters</h6>
                            <p class="mb-0 text-white-50 small">Electronic City, Bengaluru, Karnataka, India</p>
                        </div>
                    </div>

                    <div class="mb-4 d-flex align-items-start">
                        <i class="bi bi-telephone-fill me-3 fs-5"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Call Us</h6>
                            <p class="mb-0 text-white-50 small">+91 90000 00000</p>
                        </div>
                    </div>

                    <div class="mb-5 d-flex align-items-start">
                        <i class="bi bi-envelope-fill me-3 fs-5"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Email Support</h6>
                            <p class="mb-0 text-white-50 small">support@techsys.com</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-4" style="background: rgba(56, 189, 248, 0.1);">
                        <p class="small mb-0"><i class="bi bi-clock me-2"></i> Response time: Under 24 hours</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 contact-animate contact-form-card">
                <h3 class="fw-bold mb-4">Send us a Message</h3>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="john@techsys.com" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="How can we help?" required>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">Detailed Message</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Type your inquiry here..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-tech-accent px-5">
                                Send Message <i class="bi bi-send-fill ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mt-5 contact-animate contact-map">
            <div class="col-12">
                <div class="rounded-4 overflow-hidden shadow-lg border-0">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3889.97052934444!2d77.6710!3d12.8448!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae6c8888!2sElectronic%20City!5e0!3m2!1sen!2sin!4v1700000000000" 
                    width="100%" height="400" style="border:0;" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>


<script>

document.addEventListener('DOMContentLoaded', function() {

    const observerOptions = { threshold: 0.1 };



    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                // Find all animatable children in this section and trigger them

                const toAnimate = entry.target.querySelectorAll('.contact-animate, .why-card, .section-title, .why-section p');

                toAnimate.forEach(el => el.classList.add('animate-in'));

                observer.unobserve(entry.target);

            }

        });

    }, observerOptions);



    // Observe both sections

    document.querySelectorAll('#contact, .why-section').forEach(sec => observer.observe(sec));

});

</script>