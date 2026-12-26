<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceModel;
use App\Models\LeaveModel; 
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function show(){
        return view('user.attendance');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required'
        ]);

        $img = $request->image;
        $image = str_replace('data:image/png;base64,', '', $img);
        $image = str_replace(' ', '+', $image);
        
        $fileName = 'attendance_' . Auth::id() . '_' . time() . '.png';

        Storage::disk('public')->put('attendance/' . $fileName, base64_decode($image));

        AttendanceModel::create([
            'user_id'         => Auth::id(),
            'photo'           => $fileName,
            'attendance_date' => now()->toDateString(),
            'punch_in'        => now(), // Important for time calculation later
            'status'          => 1,  // 1 = Working (This "activates" the next buttons)
        ]);

       // Redirect to the reporting page instead of just going back
        return redirect()->route('attendance.index')->with('success', 'Attendance marked successfully!');

    }

    // 1. Show the page with the correct buttons based on TODAY's status
    public function index() {
        $attendance = AttendanceModel::where('user_id', Auth::id())
            ->whereDate('attendance_date', Carbon::today())
            ->first();

        return view('user.reporting_page', compact('attendance'));

    }

    // 2. Initial Punch In
    public function punchIn(Request $request) {
        // Create the record for today
        Attendance::create([
            'user_id' => Auth::id(),
            'attendance_date' => Carbon::today(),
            'punch_in' => Carbon::now(),
            'punch_in_image' => $request->image_data, // Base64 from JS
            'status' => 1 // Status: Working
        ]);

        return response()->json(['success' => 'Punched in successfully']);
    }

    // 3. Pause (Break Start)
   // AttendanceController.php

public function pause() {
    $attendance = AttendanceModel::where('user_id', Auth::id())
        ->whereDate('attendance_date', now()->toDateString())
        ->first();

    if ($attendance) {
        $attendance->update(['status' => 2, 'pause_time' => now()]);
        return response()->json(['success' => true]);
    }
    return response()->json(['error' => 'Not found'], 404);
}

public function resume() {
    $attendance = AttendanceModel::where('user_id', Auth::id())
        ->whereDate('attendance_date', now()->toDateString())
        ->first();

    if ($attendance) {
        $attendance->update(['status' => 1, 'resume_time' => now()]);
        return response()->json(['success' => true]);
    }
    return response()->json(['error' => 'Not found'], 404);
}

public function punchOut() {
    $attendance = AttendanceModel::where('user_id', Auth::id())
        ->whereDate('attendance_date', now()->toDateString())
        ->first();

    if ($attendance) {
        $now = now();
        $inTime = \Carbon\Carbon::parse($attendance->punch_in);
        
        $totalSeconds = $now->diffInSeconds($inTime);

        // Deduct break if it exists
        if ($attendance->pause_time && $attendance->resume_time) {
            $pause = \Carbon\Carbon::parse($attendance->pause_time);
            $resume = \Carbon\Carbon::parse($attendance->resume_time);
            $totalSeconds -= $resume->diffInSeconds($pause);
        }

        $attendance->update([
            'status' => 3,
            'punch_out' => $now,
            'total_hours' => round($totalSeconds / 3600, 2)
        ]);
        return response()->json(['success' => true]);
    }
    return response()->json(['error' => 'Not found'], 404);
}

    public function history()
{
    // Fetch attendance records ONLY for the logged-in user
    $history = AttendanceModel::where('user_id', Auth::id())
                ->orderBy('attendance_date', 'desc')
                ->get();

    return view('user.attendance_history', compact('history'));
}

 public function leave_index()
{
    $leave = LeaveModel::where('user_id', Auth::id())
            ->whereDate('leave_date', Carbon::today())
            ->first();

        return view('user.leave_page', compact('leave'));
}

    public function leave_store(Request $request)
    {
        $request->validate([
            'message'    => 'required|string|max:500',
            'type'       => 'required|in:casual,emergency,medical',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Standard file validation
            'frequency'  => 'required|in:part_time,full_time',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
           
        ]);

      $fileName = null;

    // Check if a file was actually uploaded
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        
        // Generate a unique name
        $fileName = 'leave_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Move the file to storage/app/public/leave
        $file->storeAs('leave', $fileName, 'public');
    }


        LeaveModel::create([
            'user_id'         => Auth::id(),
            'message'         => $request->message,
            'type'            => $request->type,
            'leave_date'      => now()->toDateString(),
            'photo'           => $fileName,
            'frequency'       => $request->frequency,
            'start_date'      => $request->start_date,
            'end_date'        => $request->end_date,
            'status'          => 'pending',
        ]);

       // Redirect to the leave page instead of just going back
        return redirect()->route('leave.leave_index')->with('success', 'Leave Application Submitted successfully!');
    }

    public function leave_history()
{
    // Fetch only leaves belonging to the logged-in employee
    $leaves = LeaveModel::where('user_id', Auth::id())
                   ->orderBy('leave_date', 'desc')
                   ->get();

    return view('user.leaves_history', compact('leaves'));
}

// Admin side
    public function showEmployee($id)
{
    $employee = User::findOrFail($id);
    
    // Using your exact structure:
    $history = AttendanceModel::where('user_id', $id)
                ->orderBy('attendance_date', 'desc')
                ->paginate(20);

    return view('admin.attendance.employee_history', compact('employee', 'history'));
}

public function adminIndex() 
{
    $today = \Carbon\Carbon::today();

    // 1. Get all logs for today with User details
    $todayLogs = AttendanceModel::with('user')
        ->whereDate('attendance_date', $today)
        ->get();

    // 2. The "Live Pulse" Summary Logic
    $stats = [
        'working'  => AttendanceModel::whereDate('attendance_date', $today)->where('status', 1)->count(),
        'on_break' => AttendanceModel::whereDate('attendance_date', $today)->where('status', 2)->count(),
        'done'     => AttendanceModel::whereDate('attendance_date', $today)->where('status', 3)->count(),
        'total_staff' => \App\Models\User::where('role', 1)->count(),
    ];

    return view('admin.attendance.index', compact('todayLogs', 'stats'));
}

public function employeeList()
{
    // Fetch all employees
    $employees = \App\Models\User::where('role', 1)->get();

    return view('admin.attendance.list', compact('employees'));
}

}