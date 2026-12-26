@extends('user.layout.app')

@section('content')
<style>
    /* Added Smooth Page Fade */
    .profile-container { 
        padding: 60px 0; 
        background: #f1f5f9; 
        min-height: 100vh;
        animation: fadeIn 0.5s ease-in;
    }
    
    .glass-card {
        background: white;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.1);
        overflow: hidden;
        display: flex;
        flex-wrap: wrap; /* Allows stacking on mobile */
    }

    .profile-side {
        background: #0f172a; /* Deep Navy */
        color: white;
        padding: 40px;
        flex: 1 1 350px; /* Sidebar width control */
        display: flex;
        flex-direction: column;
    }

    .profile-main { 
        flex: 2 1 500px; 
        padding: 50px; 
        background: white;
    }

    .avatar-box {
        width: 80px; height: 80px;
        background: linear-gradient(135deg, #38bdf8, #0ea5e9);
        border-radius: 20px;
        display: grid; place-items: center;
        font-size: 2rem; font-weight: 800; color: white !important;
        margin-bottom: 20px;
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3);
    }

    .info-label { 
        font-size: 0.75rem;  
        text-transform: uppercase; 
        color: #94a3b8 !important; /* Faded blue for dark background */
        letter-spacing: 1.5px; 
        font-weight: 700;
        margin-top: 25px;
        margin-bottom: 5px;
    }

    .form-control { 
        border-radius: 12px; 
        padding: 12px; 
        border: 2px solid #f1f5f9;
        transition: 0.3s;
    }
    
    .form-control:focus {
        border-color: #38bdf8;
        box-shadow: none;
    }

    .btn-update { 
        background: #0f172a; 
        color: white; 
        border-radius: 12px; 
        padding: 14px 35px; 
        font-weight: 700; 
        border: none; 
        transition: 0.3s; 
    }
    
    .btn-update:hover { 
        background: #0ea5e9; 
        transform: translateY(-2px); 
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="profile-container">
    <div class="container">
        <div class="glass-card">
            <div class="profile-side">
                <div class="avatar-box">{{ substr($user->name, 0, 1) }}</div>
                <h3 class="fw-bold mb-0 text-white">{{ $user->name }}</h3>
                <p class="text-info small mb-4">ID: #SYS-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
<div class="info-group">
    <div class="info-label" style="color: #94a3b8;">Current Role</div>
    <div class="mt-1">
        @php
            $roles = [0 => 'User', 1 => 'Employee', 2 => 'HR', 3 => 'Admin'];
            $roleName = $roles[$user->role] ?? 'User';
        @endphp
        <span class="badge rounded-pill" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); padding: 10px 20px;">
            <i class="bi bi-shield-lock me-2"></i>{{ $roleName }}
        </span>
    </div>
    
    <div class="info-label" style="color: #94a3b8;">Designation</div>
    <div class="fw-bold mt-1 text-white fs-5" style="letter-spacing: 0.5px;">
        {{ $user->designation ?? 'Manager' }}
    </div>
    
    <div class="mt-4 pt-4 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
        <p class="mb-0" style="color: #cbd5e1; font-size: 0.8rem; line-height: 1.5; opacity: 0.8;">
            <i class="bi bi-info-circle me-1" style="color: #38bdf8;"></i> 
            Contact HR Department to modify your role or official designation.
        </p>
    </div>
</div>
            </div>

            <div class="profile-main">
                <h4 class="fw-bold mb-4" style="color: #0f172a;">Account Settings</h4>
                
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success rounded-4 border-0 mb-4 py-3" style="background: #dcfce7; color: #166534;">
                        <i class="bi bi-check-circle-fill me-2"></i> Profile details updated successfully.
                    </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Mobile Number</label>
                            <input type="text" name="mobile_no" class="form-control" value="{{ old('mobile_no', $user->mobile_no) }}" placeholder="e.g. +91 00000 00000">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted text-uppercase">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn-update">Update Profile</button>
                    </div>
                </form>

               <div class="mt-5 pt-5 border-top" style="border-color: #f1f5f9 !important;">
    <h4 class="fw-bold mb-1" style="color: #0f172a;">Update Password</h4>
    <p class="text-muted small mb-4">Update your password to keep your TechSys account secure.</p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

       <div class="row g-3">
                <div class="col-md-4 position-relative">
                    <label class="form-label fw-bold small text-muted text-uppercase">Current Password</label>
                    <div class="position-relative">
                        <input type="password" name="current_password" id="currentPassword" class="form-control">
                        <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="cursor:pointer; z-index: 10;" onclick="togglePassword('currentPassword', this)"></i>
                    </div>
                    @if($errors->updatePassword->has('current_password'))
                        <span class="text-danger smaller d-block mt-1">{{ $errors->updatePassword->first('current_password') }}</span>
                    @endif
                </div>

                <div class="col-md-4 position-relative">
                    <label class="form-label fw-bold small text-muted text-uppercase">New Password</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="newPassword" class="form-control">
                        <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="cursor:pointer; z-index: 10;" onclick="togglePassword('newPassword', this)"></i>
                    </div>
                    @if($errors->updatePassword->has('password'))
                        <span class="text-danger smaller d-block mt-2">{{ $errors->updatePassword->first('password') }}</span>
                    @endif
                </div>

                <div class="col-md-4 position-relative">
                    <label class="form-label fw-bold small text-muted text-uppercase">Confirm New Password</label>
                    <div class="position-relative">
                        <input type="password" name="password_confirmation" id="confirmPassword" class="form-control">
                        <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="cursor:pointer; z-index: 10;" onclick="togglePassword('confirmPassword', this)"></i>
                    </div>
                </div>
            </div>
             </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-dark fw-bold rounded-3 px-4 py-2" style="background: #0f172a;">
                Save New Password
            </button>
        </div>
    </form>
</div>
            </div> </div>
    </div>
</div>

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
</script>
@endsection