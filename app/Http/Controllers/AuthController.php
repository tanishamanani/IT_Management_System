<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    // shows normal login page pwd
    public function loginPage()
    {
        return view('login');
    }

    protected function throttleKey(Request $request)
{
    return Str::lower($request->input('email')) . '|' . $request->ip();
}


    // Handle login
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

       $key = $this->throttleKey($request);
       $remember = $request->filled('remember');


    // Check if user is blocked
    if (RateLimiter::tooManyAttempts($key, 3)) {
        $seconds = RateLimiter::availableIn($key);
        throw ValidationException::withMessages([
            'email' => "Too many login attempts. Try again after {$seconds} seconds."
        ]);
    }
      if (!Auth::attempt($credentials, $remember)) {

        // Increment attempts
        RateLimiter::hit($key, 300); // 5 minutes

        $attemptsLeft = 3 - RateLimiter::attempts($key);

        if ($attemptsLeft <= 0) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. You are blocked for 5 minutes.'
            ]);
        }

        throw ValidationException::withMessages([
            'email' => "Invalid email or password. {$attemptsLeft} attempts remaining."
        ]);
    }

     if (!Auth::user()->status) {
    Auth::logout();
    return redirect()->route('login')->withErrors(['email' => 'Your account has been blocked by Admin.']);
}

        // Successful login
    RateLimiter::clear($key);
    $request->session()->regenerate();

    $user = Auth::user();

    // Redirect logic based on numeric roles
    return match ($user->role) {
    3 => redirect()->route('admin.dashboard')->with('success', 'Welcome Admin'),
    2 => redirect()->route('hr.dashboard')->with('success', 'Welcome HR'),
    default => redirect()->route('user.layout.dashboard')->with('success', 'Login successful!'),
};

}

 //Show register page
    public function registerPage() {
         return view('register');
}

    // Handle registration
    public function register(Request $request)
    {
        // Validate inputs
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile_no' => 'required|digits:10',
            'designation' => 'nullable|string|max:255',
            'password' => [
                'required',
                'min:6',
                'max:18',
                'confirmed',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).+$/'
            ],
        ], [
            'password.confirmed' => 'Password and Confirm Password do not match',
            'password.regex' => 'Password must be 6-18 characters, include letters, numbers & special character',
            'mobile_no.digits' => 'Mobile number must be exactly 10 digits',
        ]);

        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
                'designation' => $request->designation,
                'password' => Hash::make($request->password),
                'role' => 0,
                'entry_by' => 1,      // System user ID
                'update_by' => 1,     // System user ID
                'entry_date' => now(),
                'update_date' => now(),
            ]);

            return redirect()->route('login')->with('success', 'Registration successful! Please login to continue.');

        } catch (\Exception $e) {
            // Unexpected error
            dd($e->getMessage());
            //return redirect()->back()->withInput()->with('error', 'An unexpected error occurred.');
        }
    }
 
    // Shows OTP login page
    public function sendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    // Generate OTP
    $otp = rand(100000, 999999);

    // Store OTP in session (valid for 5 minutes)
    session([
        'otp_email' => $request->email,
        'otp_code' => $otp,
        'otp_expires_at' => now()->addMinutes(5)
    ]);

    // Send OTP email
    \Mail::raw(
        "Your OTP is: $otp\nThis OTP is valid for 5 minutes.",
        function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Your Login OTP');
        }
    );

    return back()->with('success', 'OTP sent successfully to your email');
}

public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required'
    ]);

    // Expiry check
    if (!session()->has('otp_expires_at') ||
        now()->greaterThan(session('otp_expires_at'))) {
        return back()->with('error', 'OTP expired. Please resend.');
    }

    // OTP match check
    if ($request->otp != session('otp_code')) {
        return back()->with('error', 'Invalid OTP');
    }

    // OTP success → clear OTP session
    session()->forget(['otp_code', 'otp_expires_at']);

    // TEMPORARY LOGIN (email-based)
    session(['logged_in_email' => session('otp_email')]);

    return redirect()->route('user.dashboard');
}

 public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();
    Cookie::queue(Cookie::forget('remember_email'));


    return redirect()->route('login')->with('success', 'Logged out successfully');
}

}