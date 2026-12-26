<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\LeaveModel;
use App\Models\User; 
use App\Models\TaskUser;
use App\Models\Task;
use App\Models\CarrierApplication;
use App\Models\AttendanceModel;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminController extends Controller
{
  public function AdminDashboard(){
    
    // 1. Fetch Totals for the Top Cards
        $stats = [
            'total_users'      => User::count(),
            'active_tasks'     => TaskUser::where('status', '!=', 'completed')->count(),
            'pending_leaves'   => LeaveModel::where('status', 'pending')->count(),
            'open_tickets'     => SupportTicket::where('status', 'Pending')->count(),
            'attendance_today' => AttendanceModel::whereDate('attendance_date', today())->count(),
        ];

        // 2. Fetch Recent Activity Logs (The "Everything" Feed)
        // We fetch the latest 3-5 items from each category
        $recentUsers = User::latest('entry_date')->take(3)->get()->map(function($item) {
        $item->log_type = 'User';
        $item->log_icon = 'fa-user-plus';
        $item->log_color = 'success';
        $item->log_message = "New user registered: " . $item->name;
        
        // FORCE the string into a Carbon Object here
        $item->display_date = $item->entry_date ? Carbon::parse($item->entry_date) : now();
        return $item;
        });

       $recentTasks = Task::latest()->take(3)->get()->map(function($item) {
        $item->log_type = 'Task';
        $item->log_icon = 'fa-tasks';
        $item->log_color = 'cyan';
        $item->log_message = "New task created: " . $item->title;
        
        // Use created_at or your custom task date column here
        $item->display_date = $item->created_at ? Carbon::parse($item->created_at) : now();
        return $item;
        });

        $recentLeaves = LeaveModel::latest('leave_date')->take(3)->get()->map(function($item) {
            $item->log_type = 'Leave';
            $item->log_icon = 'fa-calendar-minus';
            $item->log_color = 'warning';
            $item->log_message = "New leave request from " . ($item->user->name ?? 'Employee');

            $item->display_date = $item->leave_date ? Carbon::parse($item->leave_date) : now();
            return $item;
        });

        // 3. Merge and Sort the logs by time
        $logs = $recentUsers->concat($recentTasks)->concat($recentLeaves)
                ->sortByDesc('display_date')
                ->take(8);

        return view('admin.home', compact('stats', 'logs'));
    }

  public function TicketTablePage()
{
    $tickets = SupportTicket::all(); 
    return view('admin.support_table', compact('tickets'));
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:Pending,In_review,Complete,Closed'
    ]);

    SupportTicket::findOrFail($id)->update([
        'status' => $request->status,
    ]);

    return back();
}

public function index()
{
    // Fetch all leave requests, newest first
    $leaves = LeaveModel::orderBy('id', 'desc')->get();
    return view('admin.leave_application', compact('leaves'));
}

public function approve(Request $request, $id)
{
    $leave = LeaveModel::findOrFail($id);
    
    $leave->update([
        'status' => 'approved',
        'approved_by' => Auth::user()->name // Captures Admin or HR name
    ]);

    return back()->with('success', 'Leave approved by ' . Auth::user()->name);
}

}
