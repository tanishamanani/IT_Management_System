@extends('user.layout.app')

@section('title', 'Sign Up | IT Management System')

@section('content')
<main id="main">
    <section class="register-wrapper py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;" data-aos="zoom-in" data-aos-delay="100">
                        <div class="row g-0">
                            
                            <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center p-5 text-white" 
                                 style="background: linear-gradient(135deg, #6284bb 0%, #263d5d 100%);">
                                <div class="mb-4">
                                   
                                    <h2 class="display-6 fw-bold">IT Management System</h2>
                                    <div style="width: 50px; height: 4px; background: #121b99;" class="mb-4"></div>
                                </div>
                                <p class="lead opacity-75">Streamline your college IT operations. Manage assets, track tickets, and monitor system health in one unified platform.</p>
                                
                                <ul class="list-unstyled mt-4">
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-info me-2"></i> Role-based access control</li>
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-info me-2"></i> Real-time asset tracking</li>
                                    <li class="mb-3"><i class="bi bi-check-circle-fill text-info me-2"></i> Automated support logs</li>
                                </ul>

                                <div class="mt-5 small opacity-50">
                                    © 2026 TechSys Solutions. All rights reserved.
                                </div>
                            </div>

                            <div class="col-lg-7 bg-white p-4 p-md-5">
                                <div class="mb-5">
                                    <h3 class="fw-bold mb-1" style="color: #224abe;">Create Account</h3>
                                    <p class="text-muted small">Fill in the information below to register.</p>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger border-0 shadow-sm py-2 small mb-4">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ url('/register') }}" method="POST">
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="form-floating border-bottom">
                                                <input type="text" name="name" class="form-control border-0 bg-transparent px-0" id="floatName" placeholder="Name" value="{{ old('name') }}" required>
                                                <label for="floatName" class="px-0 text-muted small text-uppercase fw-bold">Full Name</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating border-bottom">
                                                <input type="email" name="email" class="form-control border-0 bg-transparent px-0" id="floatEmail" placeholder="Email" value="{{ old('email') }}" required>
                                                <label for="floatEmail" class="px-0 text-muted small text-uppercase fw-bold">Email Address</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating border-bottom">
                                                <input type="number" name="mobile_no" class="form-control border-0 bg-transparent px-0" id="floatPhone" placeholder="Phone" value="{{ old('mobile_no') }}" required>
                                                <label for="floatPhone" class="px-0 text-muted small text-uppercase fw-bold">Mobile No</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating border-bottom">
                                                <input type="text" name="designation" class="form-control border-0 bg-transparent px-0" id="floatDesig" placeholder="Designation" value="{{ old('designation') }}">
                                                <label for="floatDesig" class="px-0 text-muted small text-uppercase fw-bold">Designation (Optional)</label>
                                            </div>
                                        </div>

                                       <div class="col-md-6">
                                            <div class="form-floating border-bottom position-relative">
                                                <input type="password" name="password" class="form-control border-0 bg-transparent px-0" id="regPass" placeholder="Password" required>
                                                <label for="regPass" class="px-0 text-muted small text-uppercase fw-bold">Password</label>
                                                <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-2 text-muted" style="cursor:pointer; z-index: 10;" onclick="togglePassword('regPass', this)"></i>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating border-bottom position-relative">
                                                <input type="password" name="password_confirmation" class="form-control border-0 bg-transparent px-0" id="confPass" placeholder="Confirm" required>
                                                <label for="confPass" class="px-0 text-muted small text-uppercase fw-bold">Confirm Password</label>
                                                <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-2 text-muted" style="cursor:pointer; z-index: 10;" onclick="togglePassword('confPass', this)"></i>
                                            </div>
                                        </div>

                                <div class="col-12 mt-4">
                                    <div class="p-4 rounded-4" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                                        
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="bi bi-shield-check text-info fs-4 me-2"></i>
                                            <h6 class="fw-bold mb-0" style="color: #475569; letter-spacing: 0.5px; font-size: 0.95rem;">PASSWORD SECURITY POLICY</h6>
                                        </div>
                                        
                                        <div class="d-flex flex-wrap justify-content-between">
                                            <div class="me-3 mb-1" style="font-size: 0.85rem; color: #64748b;">
                                                <i class="bi bi-check2-circle me-1 text-info"></i> 6-18 characters
                                            </div>
                                            <div class="me-3 mb-1" style="font-size: 0.85rem; color: #64748b;">
                                                <i class="bi bi-check2-circle me-1 text-info"></i> Letters (A-Z, a-z)
                                            </div>
                                            <div class="me-3 mb-1" style="font-size: 0.85rem; color: #64748b;">
                                                <i class="bi bi-check2-circle me-1 text-info"></i> One Digit (0-9)
                                            </div>
                                            <div class="me-3 mb-1" style="font-size: 0.85rem; color: #64748b;">
                                                <i class="bi bi-check2-circle me-1 text-info"></i> Special character
                                            </div>
                                        </div>
                                </div>

                                 <div class="col-12 mt-5">
                                            <button type="submit"class="btn btn-primary w-100 py-3 fw-bold shadow-lg" style="border-radius: 12px; background: #224abe; border: none; transition: 0.3s;">
                                                SIGN UP <i class="bi bi-arrow-right ms-2"></i>
                                            </button>
                                        </div><br/>

                                        <div class="col-12 text-center">
                                            <p class="small text-muted mb-0">Already registered? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: #224abe;">Log In</a></p>
                                            <a href="{{ route('home') }}" class="text-muted small text-decoration-none">
                                                    <i class="bi bi-house me-1"></i> Home</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div></div>
            </div>
        </div>
    </section>
</main>

<style>

    /* 1. GLOBAL BROWSER COMPATIBILITY RESETS (Critical for Edge) */
    input::-ms-reveal,
    input::-ms-clear {
        display: none !important;
    }

    input::-webkit-contacts-auto-fill-button,
    input::-webkit-credentials-auto-fill-button {
        visibility: hidden !important;
        display: none !important;
        pointer-events: none;
    }

    /* Remove the default Bootstrap focus blue box around inputs */
    .form-control:focus {
        box-shadow: none;
        border-bottom: 2px solid #1e293b !important;
    }
    .form-floating > label {
        transition: all 0.2s ease-in-out;
    }
    .register-wrapper {
        min-height: calc(100vh - 100px); /* Adjust based on your header height */
        display: flex;
        align-items: center;
    }
</style>
@endsection

@section('scripts')
<script>
   function togglePassword(fieldId, icon) {
        const input = document.getElementById(fieldId);
        if (input.type === "password") {
            input.type = "text";
            $(icon).removeClass("bi-eye-slash").addClass("bi-eye");
        } else {
            input.type = "password";
            $(icon).removeClass("bi-eye").addClass("bi-eye-slash");
        }
    }

    $(document).ready(function() {
        // Auto-hide alerts after 4 seconds
        setTimeout(() => {
            $('.alert').fadeOut('slow');
        }, 4000);
    });
</script>
@endsection