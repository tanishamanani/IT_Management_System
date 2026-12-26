@extends('user.layout.app')

@section('title', 'Forgot Password | IT Management System')

@section('content')

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-12/assets/css/login-12.css">

<section class="py-3 py-md-5 py-xl-8">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 text-center">
        <h2 class="fw-bold mb-3">Forgot Password</h2>
        <p class="mb-4">Enter your email to reset your password</p>

        <form method="POST" action="forgot-password" id="forgotPasswordForm">
           @csrf
          <div class="form-floating mb-3">
            <input type="email" name="email" value="{{ old('email') }}" class="form-control border-0 border-bottom rounded-0" placeholder="Email" required>
            <label>Email</label>
          </div>

          @error('email')
             <div class="text-danger mb-3">{{ $message }}</div>
          @enderror

          <div class="d-grid">
            <button type="submit" class="btn btn-dark rounded-0 d-flex justify-content-center align-items-center gap-2" id="submitBtn">
              <span id="btnText">Send Reset Link</span>
              <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>
          </div>
        </form>

        <div class="mt-3">
          <a href="{{ route('login') }}">Back to Login</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
    document.getElementById('forgotPasswordForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const text = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');

        // 1. Update text and remove 'd-none' to reveal the Bootstrap spinner
        text.innerText = 'Sending...';
        spinner.classList.remove('d-none');
        
        // 2. Prevent double-clicking using CSS (leaves HTML submission intact)
        btn.style.pointerEvents = 'none'; 
        btn.style.opacity = '0.7'; 
    });
</script>

@endsection