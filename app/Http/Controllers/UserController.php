<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\CarrierApplication;
use App\Models\JobOpening;
use App\Models\user;
use App\Models\Task;
use App\Models\TaskUser;
use App\Models\ContactModel;
use App\Models\LeaveModel;
use App\Models\AttendanceModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{

//====== USER DASHBOARD =================

public function UserDashboard()
{
    $user = Auth::user();

    // Counts for everyone
    $ticketCount = \App\Models\SupportTicket::where('email', $user->email)->count();
    $jobAppCount = \App\Models\CarrierApplication::where('email', $user->email)->count();

    // Specific to Employees (Role 1)
    $pendingLeaves = 0;
    $latestLeaveStatus = null;
    $unseenTasks = 0;
    $pendingTasks = 0;

    if($user->role == 1) {
        $pendingLeaves = \App\Models\LeaveModel::where('user_id', $user->id)->where('status', 'pending')->count();
        $latestLeaveStatus = \App\Models\LeaveModel::where('user_id', $user->id)->orderBy('id', 'desc')->first()?->status;

      
        // Pending = Everything that IS NOT 'completed'
        $pendingTasks = auth()->user()->tasks()
            ->wherePivotIn('status', ['seen', 'ongoing', 'pause', 'unseen'])
            ->count();

        // Unseen = Specifically only the ones marked 'unseen'
        $unseenTasks = auth()->user()->tasks()
            ->wherePivot('status', 'unseen')
            ->count();
        
    }


    $userId = auth()->id();
    $currentMonth = now()->month;
    $currentYear = now()->year;

    // --- Task Data ---
    $taskStats = TaskUser::where('user_id', $userId)
        ->selectRaw("
            count(case when status = 'completed' then 1 end) as completed,
            count(case when status = 'ongoing' then 1 end) as ongoing,
            count(case when status = 'unseen' then 1 end) as pending
        ")->first();

        // --- Attendance Data (Example logic) ---
    // Count days present this month
    $presentCount = AttendanceModel::where('user_id', $userId)
    ->whereMonth('attendance_date', $currentMonth)
    ->whereYear('attendance_date', $currentYear)
    ->whereIn('status', [1, 3]) // 1: Working, 3: Done
    ->count();
        
    // Count approved leaves this month
    $leaveCount = LeaveModel::where('user_id', $userId)
        ->whereMonth('start_date', $currentMonth)
        ->where('status', 'approved')
        ->count();

    // Assume 22 working days per month for the "Absent" calculation
    $absentCount = max(0, 22 - ($presentCount + $leaveCount));

    return view('dashboard', compact(
        'ticketCount', 'jobAppCount', 'pendingLeaves', 
        'latestLeaveStatus', 'unseenTasks', 'pendingTasks', 'taskStats', 
        'presentCount', 'leaveCount', 'absentCount'
    ));
}



    public function myApplications()
    {
        // Fetch applications for the logged-in user
        $applications = CarrierApplication::where('email', Auth::user()->email)
                        ->with('job')
                        ->orderBy('entry_date', 'desc')
                        ->get();

        return view('user.applications.index', compact('applications'));
    }

//================== SUPPORT TICKET CONTRLLER ====================

    public function SupportTickets()
    {
        $email = Auth::user()->email;
        
        $tickets = SupportTicket::where('email', $email)
        ->orderBy('id', 'desc')
        ->get();

        return view('user.ticket-show', compact('tickets'));
    }


   public function support(Request $request)
    {
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email:rfc,dns',
        'phone_no' => 'required|digits:10',
        'support_type' => 'required|in:new_feature,issue',
        'new_feature_description' => 'required_if:support_type,new_feature',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'issue_decription' => 'required_if:support_type,issue',
    ]);

   $imageName = null;

if ($request->hasFile('image')) {
    $image = $request->file('image');

    if ($image->isValid()) {
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/issues'), $imageName);
    }
}

    SupportTicket::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone_no' => $request->phone_no,
        'support_type' => $request->support_type,
        'new_feature_description' => $request->new_feature_description,
        'issue_decription' => $request->issue_decription,
        'image' => $imageName,
        'status' => 'pending',
    ]);

    return redirect()->back()->with('success', 'Your support ticket has been launched successfully!');
    
}

//===== CONTACT FORM CONTROLLER ===========

public function ShowContact(){
    return view('user.layout.contact');
}

public function StoreContact(Request $request){
   

    $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'subject'     => 'required|string',
            'message'     => 'required|string',
        ]);

        ContactModel::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'subject'     => $request->subject,
            'message'     => $request->message,  
        ]);

        return redirect()->route('contact')->with('success', 'Form submitted successfully!');
}


//====== JOB OPENING CONTROLLER AND CARRER APPLICATION  ==============


// Show job cards with Search & Filter
public function jobList(Request $request)
{
    //dd($request->all());

    $query = JobOpening::query();

    // 1. Search by Title
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // 2. Filter by Job Type (Frontend, Backend, etc.)
    // Note: Ensure your database has a 'category' or 'type' column
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    $jobs = $query->get();

    $existingCategories = JobOpening::whereNotNull('category')
                                    ->distinct()
                                    ->pluck('category');
    
    return view('user.job_cards', compact('jobs', 'existingCategories'));
}

        // Show the specific user's applications
public function CareerApplication()
{
    // Check if user is logged in
    if (!Auth::check()) {
        return redirect()->route('register')->with('error', 'Please register to view your applications.');
    }

    $email = Auth::user()->email;
    
    $applications = CarrierApplication::with('job')
        ->where('email', $email) 
        ->orderBy('id', 'desc')
        ->get();

    return view('user.career-show', compact('applications'));
}


public function createApplication(JobOpening $job)
{
   
    return view('user.career', compact('job'));

}

public function jobProcess()
{
    return view('job-process');
}

 public function storeCareerApplication(Request $request)
    {
        
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'content'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'resume'      => 'required|file',
            'job_id'      => 'required|exists:job_opening,id',
            
        ]);

        CarrierApplication::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'content'     => $request->content,
            'description' => $request->description,
            'resume'      => $request->file('resume')->store('resumes','public'),
            'job_id'      => $request->job_id,
            'status'      => 'pending',
            'entry_date'  => now(),
            'entry_by'    => auth()->id() ?? 1,
        ]);

        return redirect()->route('career.create', $request->job_id)->with('success', 'Application submitted successfully!');
    }


// Show the Edit Form
public function edit($id)
{
    // Check by ID and ensure it belongs to the logged-in user (using entry_by)
    $application = CarrierApplication::where('id', $id)
                    ->where('entry_by', auth()->id()) 
                    ->firstOrFail();

    // Strict Rule: If not pending, they cannot reach the edit page
    if ($application->status !== 'pending') {
        return redirect()->back()->with('error', 'Applications under review cannot be modified.');
    }

   // 3. FIX: Fetch all active job openings for the dropdown
    $jobs = \App\Models\JobOpening::all(); 

    // 4. Pass both to the view
    return view('user.applications.edit', compact('application', 'jobs'));
}

// Handle the Update Request
public function update(Request $request, $id)
{
    $application = CarrierApplication::where('id', $id)
                    ->where('entry_by', auth()->id())
                    ->firstOrFail();

    if ($application->status !== 'pending') {
        return redirect()->route('user.applications')->with('error', 'Access Denied.');
    }

    $request->validate([
        'content'     => 'required|string|max:255',
        'description' => 'nullable|string',
        'resume'      => 'nullable|file|mimes:pdf,docx|max:5120',
    ]);

    $data = [
        'content'     => $request->content,
        'description' => $request->description,
        'update_date' => now(),
        'update_by'   => auth()->id(),
    ];

    // Handle new resume upload if provided
    if ($request->hasFile('resume')) {
        // Delete old resume to save space in storage
        if ($application->resume) {
            Storage::disk('public')->delete($application->resume);
        }
        $data['resume'] = $request->file('resume')->store('resumes', 'public');
    }

    $application->update($data);

    return redirect()->route('user.applications')->with('success', 'Application updated successfully!');
}


public function destroyCareerApplication($id) {
    $application = Application::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
    
    // Only allow delete if still pending
    if($application->status == 'pending') {
        $application->delete();
        return redirect()->back()->with('success', 'Application removed.');
    }

    return redirect()->back()->with('error', 'Cannot delete application already under review.');
}

public function track($id)
{
    // Find the specific ticket or throw a 404 error if it doesn't exist
    $ticket = \App\Models\SupportTicket::where('id', $id)
                ->where('email', auth()->user()->email) // Security: Ensure it's theirs
                ->firstOrFail();

    return view('user.ticket-track', compact('ticket'));
}
}