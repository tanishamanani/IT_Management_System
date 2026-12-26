@extends('user.layout.app')

@section('title', 'Sign In | IT Management System')

@section('content')
<main id="main">
    <section class="register-wrapper py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;" data-aos="zoom-in">
                        <div class="row g-0">
                            
                            <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center p-5 text-white" 
                                 style="background: linear-gradient(135deg,  #6284bb 0%,  #263d5d 100%);">
                                <div class="mb-4">
                                    <h2 class="display-6 fw-bold">IT Management System</h2>
                                    <div style="width: 60px; height: 5px; background: #121b99;" class="mb-4 rounded"></div>
                                </div>
                                
                                <p class="lead opacity-90">Welcome back! Please enter your credentials to access your personalized IT dashboard and management tools.</p>
                                
                                <div class="mt-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                            <i class="bi bi-key-fill text-primary"></i>
                                        </div>
                                        <span>Secure Session Encryption</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                            <i class="bi bi-person-badge-fill text-primary"></i>
                                        </div>
                                        <span>Single Sign-On Ready</span>
                                    </div>
                                </div>

                                <div class="mt-auto small pt-5 opacity-75 font-monospace">
                                    SECURE_LOGIN
                                </div>
                            </div>

                            <div class="col-lg-7 bg-white p-4 p-md-5">
                                <div class="mb-5">
                                    <h3 class="fw-bold mb-1" style="color: #224abe;">Welcome Back</h3>
                                    <p class="text-muted small">Log in to continue to your dashboard.</p>
                                </div>

                                {{-- Success Message --}}
                                @if(session()->has('success'))
                                <div class="alert alert-success border-0 shadow-sm py-2 small mb-4">
                                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                                </div>
                                @endif

                                <form action="{{ url('/login') }}" method="POST">
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <div class="form-floating custom-input border-bottom">
                                                <input type="email" name="email" class="form-control border-0 bg-transparent px-0" id="loginEmail" placeholder="Email" value="{{ old('email') }}" required>
                                                <label for="loginEmail" class="px-0 text-muted small text-uppercase fw-bold">Email Address</label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-floating custom-input border-bottom position-relative">
                                                <input type="password" name="password" class="form-control border-0 bg-transparent px-0" id="loginPassword" placeholder="Password" required>
                                                <label for="loginPassword" class="px-0 text-muted small text-uppercase fw-bold">Password</label>
                                                <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-2 text-muted" style="cursor:pointer" onclick="togglePassword('loginPassword', this)"></i>
                                            </div>
                                        </div>

                                        <div class="col-12 d-flex justify-content-between align-items-center">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                                <label class="form-check-label text-muted small" for="remember">Remember me</label>
                                            </div>
                                            <div class="forgot-links">
                                                <a href="{{ route('password.request') }}" class="text-decoration-none small fw-bold" style="color: #224abe;">Forgot Password?</a>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-4">
                                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-lg" style="border-radius: 12px; background: #224abe; border: none; transition: 0.3s;">
                                                SIGN IN <i class="bi bi-box-arrow-in-right ms-2"></i>
                                            </button>
                                        </div>

                                        <div class="col-12 text-center">
                                            <p class="small text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color: #224abe;">Create One</a></p>
                                            <div class="mt-3">
                                                <a href="{{ route('manual.password') }}" class="text-muted small text-decoration-none">
                                                   <i class="bi bi-shield-lock me-1"></i> Manual Reset
                                                </a>
                                                <span class="mx-2 text-muted opacity-50">|</span>
                                                <a href="{{ route('home') }}" class="text-muted small text-decoration-none">
                                                    <i class="bi bi-house me-1"></i> Home
                                                </a>
                                            </div>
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
    
    .form-control:focus {
        box-shadow: none;
        border-bottom: 2px solid #224abe !important;
    }
    .register-wrapper {
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
    }
    .custom-input label { transition: all 0.2s; }
</style>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // Toggle Password Visibility
    function togglePassword(fieldId, icon) {
        const input = document.getElementById(fieldId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        } else {
            input.type = "password";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        }
    }

    // Toastr Error Handling
    $(document).ready(function () {
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}", "Login Error", {
                    closeButton: true,
                    progressBar: true,
                    timeOut: 5000,
                    positionClass: "toast-top-right"
                });
            @endforeach
        @endif

        // Auto-fade success alert
        setTimeout(() => {
            $('.alert-success').fadeOut('slow');
        }, 4000);
    });
</script>
@endsection