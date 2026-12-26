<!DOCTYPE html>
<html>
<head>
    <title>OTP Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 mx-auto" style="max-width:400px;">
        <h4 class="text-center mb-3">Login with OTP</h4>

        <!-- Success/Error Messages -->
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Email Form -->
        <form method="POST" action="{{ route('send.otp') }}">
            @csrf
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Enter your email"
                       required value="{{ old('email') ?? session('otp_email') }}">
            </div>
            <button class="btn btn-primary w-100">Send OTP</button>
        </form>

        <hr>

        <!-- OTP Verification Form -->
        @if(session('otp_email'))
        <form method="POST" action="{{ route('verify.otp') }}">
            @csrf
            <div class="mb-3">
                <input type="text" name="otp" class="form-control" placeholder="Enter OTP" required>
            </div>

            <div class="text-muted mb-2">
                OTP expires in <span id="timer">05:00</span>
            </div>

            <button class="btn btn-success w-100">Verify OTP</button>
        </form>

        <!-- Resend OTP -->
        <form method="POST" action="{{ route('send.otp') }}" class="mt-3">
            @csrf
            <input type="hidden" name="email" value="{{ session('otp_email') }}">
            <button id="resendBtn" class="btn btn-link w-100" disabled>
                Resend OTP
            </button>
        </form>
        @endif

    </div>
</div>

<script>
let time = 300; // 5 minutes countdown
let timer = document.getElementById('timer');
let resendBtn = document.getElementById('resendBtn');

if (timer) {
    let countdown = setInterval(() => {
        let minutes = Math.floor(time / 60);
        let seconds = time % 60;

        timer.innerHTML = String(minutes).padStart(2,'0') + ":" + String(seconds).padStart(2,'0');

        time--;

        if (time < 0) {
            clearInterval(countdown);
            timer.innerHTML = "Expired";
            if(resendBtn) resendBtn.disabled = false;
        }
    }, 1000);
}
</script>

</body>
</html>
