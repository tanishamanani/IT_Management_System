@extends('user.layout.app')

@section('title', 'Forgot Password | IT Management System')


@section('content')
<div class="container mt-5" style="max-width: 500px;">
    <h3 class="mb-4">Manual Password Reset</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

     <!-- Bootstrap -->
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Login 12 CSS (reused for register UI) -->
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-12/assets/css/login-12.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <form method="POST" action="{{ url('/manual-password') }}">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
    <label class="form-label">New Password</label>
    <div class="position-relative">
        <input type="password" name="password" id="registerPassword" class="form-control" style="padding-right: 2.5rem;" required>
        <i class="bi bi-eye-slash"
           style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; color: #6c757d;"
           onclick="togglePassword('registerPassword', this)"></i>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <div class="position-relative">
        <input type="password" name="password_confirmation" id="confirmPassword" class="form-control" style="padding-right: 2.5rem;" required>
        <i class="bi bi-eye-slash"
           style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; color: #6c757d;"
           onclick="togglePassword('confirmPassword', this)"></i>
    </div>
</div>




        <button class="btn btn-dark w-100">Update Password</button>
    </form>
</div>

<script>
function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
}
</script>

@endsection
