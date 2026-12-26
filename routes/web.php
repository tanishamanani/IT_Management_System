<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\api\JobController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\AttendanceController;
use App\Mail\WelcomeMail;
use App\Http\Controllers\HolidayController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__.'/auth.php';

// -------------- Custome Routes --------------------------

Route::get('/about', function () {
    return view('user.layout.about');
})->name('about');

Route::get('/contact', [UserController::class, 'ShowContact'])->name('contact');
Route::post('/contact_store', [UserController::class, 'StoreContact'])->name('contact.store');

//login
Route::get('/login', [AuthController::class, 'loginPage']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/cookie-test', function () {
    return response('Cookie working')
        ->withCookie(cookie('l12_test', 'yes', 10));
});

//register
Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register'])->name('register');

//========================== ADMIN PROTECTED ROUTES ================================================================
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Admin panel
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');

    //HR side table for leave applications
    Route::get('/admin/leave', [AdminController::class, 'index'])->name('admin.leave.index');
    Route::post('/leave/{id}/approve', [AdminController::class, 'approve'])->name('admin.leave.approve');


    //=========== TASK ROUTE====================
    Route::get('/tasks/assign', [TaskController::class, 'create'])->name('tasks.assign.create');
    Route::post('/tasks/assign', [TaskController::class, 'store'])->name('tasks.assign');

    // Edit & Update Logic
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}/update', [TaskController::class, 'update'])->name('tasks.update');
    
    // Delete Logic
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.delete');

    // --- Task Status Tracker ---
    // This is the new page for the admin to see employee progress
    Route::get('/tasks/status', [TaskController::class, 'statusTracker'])->name('admin.tasks.status');

    //=============== USER MANAGEMENT ROUTE=========================
    // 1. Main List & Search
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    // 2. Update Role/Designation
    Route::patch('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    // 3. Toggle Block/Unblock Status
    Route::post('/admin/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('admin.users.status');
    // 4. Manual Password Reset (Asking for new password)
    Route::post('/admin/users/{user}/manual-reset', [AdminUserController::class, 'manualReset'])->name('admin.users.manualReset');
    // 5. Delete User
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');


    //============== ATTENDENCE ROUTE ================================= 
    Route::get('/admin/attendance/today', [AttendanceController::class, 'adminIndex'])->name('admin.attendance.today');
    // The route for specific employee history
    Route::get('/attendance/history/{id}', [AttendanceController::class, 'showEmployee'])->name('admin.attendance.show');
    // The list of all employees 
    Route::get('/attendance/employees', [AttendanceController::class, 'employeeList'])->name('admin.attendance.list');


});



// ====================== HR ROUTES ===============================================

Route::middleware(['auth', 'hr'])->group(function () {
    
// HR Dashboard
    Route::get('/hr/dashboard', [HRController::class, 'index'])->name('hr.dashboard');



    

});


// ====================== HR & ADMIN COMMON ROUTES ===============================================


Route::middleware(['auth'])->group(function () {

     //========= CAREER ROUTES ================
    //career table show
    Route::get('/career_table', [JobController::class, 'CareerTablePage'])->name('career.table');
    //career application edit & update
    Route::get('/user/career/{id}/edit', [JobController::class, 'editCareer'])->name('career.edit'); //shows edit form with data
    Route::put('/user/career/{id}', [JobController::class,'updateCareer'])->name('career.update'); //updates data in db
    Route::put('/career/{id}/status', [JobController::class,'updateStatus']) ->name('career.updateStatus'); //updates status


   //=========== JOBS ROUTES =================
    Route::get('/job', [JobController::class, 'jobTablePage'])->name('job');
    Route::get('/jobs', [JobController::class, 'create'])->name('job.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('job.store');
    Route::get('/job/{id}/edit', [JobController::class, 'edit']);
    Route::put('/job/{id}', [JobController::class, 'update'])->name('job.update');

    // Page to view the trash
    Route::get('/jobs/trashed', [JobController::class, 'trashed'])->name('jobs.trashed');

    Route::delete('/job-openings/force-delete/{id}', [JobController::class, 'forceDelete'])
     ->name('job-openings.force-delete');

    //========= CONTACT ROUTES ======================
    Route::get('/admin/contact-messages', [ContactController::class, 'index'])->name('contact.index');
    Route::delete('/admin/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');



    //=========== HOLIDAY ROUTE AND ONLY VIEW FOR LEAVE ===================

    // 1. The Holiday View (List & Form)
    Route::get('/admin/holidays', [HolidayController::class, 'adminIndex'])->name('holidays.admin');
    Route::post('/admin/holidays', [HolidayController::class, 'store'])->name('holidays.store');

    Route::get('/holiday/{id}/edit', [HolidayController::class, 'editHoliday'])->name('holiday.edit'); //shows edit form with data
    // 2. Update Existing Holiday (This fixes the 404)
    Route::put('/admin/holidays/{id}', [HolidayController::class, 'updateHoliday'])->name('holidays.update');
    // 3. Delete Holiday (This fixes the Delete failure)
    Route::delete('/holiday_delete/{id}', [HolidayController::class, 'destroyHoliday'])->name('holidays.destroy');


    //========== SUPOORT TICKET TABLE AND EDIT =====================
    Route::get('/ticket_table', [AdminController::class, 'TicketTablePage'])->name('ticket.table');
    Route::put('/ticket/{id}/status', [AdminController::class,'updateStatus']) ->name('ticket.updateStatus'); //updates status

});


//=============== EMPLOYEE ROUTE ==============================
Route::middleware(['auth'])->group(function () {
    

      // Users
    Route::get('/user/dashboard', [UserController::class, 'UserDashboard'])->name('user.layout.dashboard');


    //========== ATTENDANCE ROUTES ============
    Route::get('/attendance/capture', [AttendanceController::class, 'show'])->name('attendance.capture');
    Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');

    // Page to view the buttons
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

    // Attendance Actions
    Route::post('/attendance/punch-in', [AttendanceController::class, 'punchIn'])->name('attendance.punchIn');
    Route::post('/attendance/pause', [AttendanceController::class, 'pause'])->name('attendance.pause');
    Route::post('/attendance/resume', [AttendanceController::class, 'resume'])->name('attendance.resume');
    Route::post('/attendance/punch-out', [AttendanceController::class, 'punchOut'])->name('attendance.punchOut');

    // Show Leave application form
    Route::get('/leave', [AttendanceController::class, 'leave_index'])->name('leave.leave_index');
    // stores the data
    Route::post('/leave/store', [AttendanceController::class, 'leave_store'])->name('leave.leave_store');

    Route::get('/my-leave-history', [AttendanceController::class, 'leave_history'])->name('leaves.history');

    // 1. The Employee View (Calendar Only)
Route::get('/calendar', [HolidayController::class, 'viewCalendar'])->name('holidays.calendar');

// ============== USER PROFILE ROUTE =======================================
// The page where users view/edit profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    
    // The action that saves the Name/Email/Mobile
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // The action that deletes the account (if you want to keep it)
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// ========== TASK ROUTE ==================================
Route::get('/my-tasks', [TaskController::class, 'employeeDashboard'])->name('employee.dashboard');
// The route the error is asking for:
Route::get('/my-tasks/{id}', [TaskController::class, 'show'])->name('employee.tasks.show'); 
Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');



//================= Support Tracking ========================
// Page showing ALL tickets
Route::get('/tickets', [UserController::class, 'SupportTickets'])->name('tickets.show');
// Page showing ONE specific ticket (The Track Page
Route::get('/ticket/track/{id}', [UserController::class, 'track'])->name('ticket.track');

//=================== Job Application Management(career application) =============================
Route::delete('/career/delete/{id}', [UserController::class, 'destroyCareerApplication'])->name('career.delete');
Route::get('/career/{id}/edit', [UserController::class, 'edit'])->name('user.career.edit');
Route::put('/career/{id}/update', [UserController::class, 'update'])->name('user.career.update');

Route::get('/my-applications', [UserController::class, 'myApplications'])->name('user.applications');


});


//============== COMMON WITHOUT LOGIN CHECK ROUTES ==================================================


// =========== CARD CLICKING ROUTES ====================

Route::get('/user/career/applications', [UserController::class, 'CareerApplication'])
    ->name('user.career.applications');

Route::get('/user/tickets', [UserController::class, 'SupportTickets'])
    ->name('user.tickets');



//==================== support ticket ==========================

Route::get('/support_show', function () {
    return view('support-ticket');
})->name('support.show');

Route::post('/support', [UserController::class, 'support'])->name('support');




//============== Manual Password Update =======================

Route::get('/manual-password', function () {
    return view('manual-forgot-password');
}); 

Route::post('/manual-password',[PasswordController::class,'update'])->name('manual.password');

// ===================== forgot-password sned as gmail have routes in auth.php file

//=============== Test Email Route (name one)  ================

Route::post('/send-email', function (Request $request){
    $request->validate([
        'email' => 'required|email',
        'name' => 'required|string',
    ]);
    Mail::to($request->email)->send(new WelcomeMail($request->name));

    return back()->with('success','Email sent successfully!');
});

Route::get('/email-form', function () {
    return view('/user/email-form');
});

//============================================================



//========= CAREER USER FORM ======================

//career Applications show, Create & store
    Route::get('/careers', [UserController::class, 'jobList'])->name('careers.jobs');
    Route::get('/career/{job}', [UserController::class, 'createApplication'])->name('career.create');
    Route::post('/career', [UserController::class, 'storeCareerApplication'])->name('career.store');

    Route::get('/job-process', [UserController::class, 'jobProcess'])->name('users.jobProcess');
    

     
    


