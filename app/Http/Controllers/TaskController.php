<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User; 
use App\Models\TaskUser;

class TaskController extends Controller
{

public function create()
{
    // Fetch only users where role is 1 (Employee)
    $employees = User::where('role', 1)->get();
    $tasks = Task::with('users')->latest()->get();
    
    return view('admin.tasks', compact('employees', 'tasks'));
}


  public function store(Request $request)
{

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'deadline' => 'required|date|after_or_equal:today',
        'employee_ids' => 'required|array',
        'employee_ids.*' => 'exists:users,id', 
    ]);

    $task = Task::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'deadline' => $validated['deadline'],
        'admin_id' => auth()->id(), 
        'created_at'  => now(),
    ]);
    

    // Link the task to the selected employee IDs in the pivot table
    $task->users()->sync($validated['employee_ids']);

    return redirect()->back()->with('success', 'Task assigned successfully!');
}

public function edit($id)
{
    $task = Task::with('users')->findOrFail($id); // Get task with its assigned users
    $employees = User::where('role', 1)->get(); // Get list of employees
    $tasks = Task::with('users')->latest()->get();
    
    return view('admin.tasks', compact('task', 'employees', 'tasks'));
}

public function update(Request $request, $id)
{
    $task = Task::findOrFail($id);
    
    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'deadline' => $request->deadline,
        'updated_at'  => now(),
    ]);

    // This updates the task_user pivot table automatically
    $task->users()->sync($request->employee_ids);

    return redirect()->route('tasks.assign.create')->with('success', 'Task updated successfully!');
}


public function statusTracker()
{
    $assignments = TaskUser::with(['task', 'user'])->latest()->get();

    return view('admin.task_status', compact('assignments'));
}

public function destroy($id)
{
    // 1. Find the task
    $task = Task::findOrFail($id);

    // 2. Detach all assigned employees from the pivot table (task_user)
    $task->users()->detach();

    // 3. Delete the task record
    $task->delete();

    // 4. Redirect back with success message
    return redirect()->route('tasks.assign.create')->with('success', 'Task and all associated assignments deleted successfully!');
}

public function updateStatus(Request $request, $taskId)
{
    $status = $request->status;
    $completedAt = ($status === 'completed') ? now() : null;

    auth()->user()->tasks()->updateExistingPivot($taskId, [
        'status' => $status,
        'completed_at' => $completedAt
    ]);

    return redirect()->back();
}


public function employeeDashboard()
{
    // Fetch tasks belonging to the authenticated user via the relationship
    // This automatically filters tasks where the user is assigned in the pivot table
    $tasks = auth()->user()->tasks()
                ->withPivot('status', 'completed_at')
                ->orderBy('deadline', 'asc')
                ->get();

    return view('user.tasks_page', compact('tasks'));
}

// app/Http/Controllers/TaskController.php

public function show($id)
{
    // Find the task and ensure it belongs to this user
    $task = auth()->user()->tasks()
        ->withPivot('status', 'completed_at')
        ->findOrFail($id);

    return view('user.task_show', compact('task'));
}
}
