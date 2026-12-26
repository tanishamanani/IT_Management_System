@extends('admin.layout.app')

@section('title', isset($task) ? 'Edit Task' : 'Task Assignment')

@section('content')

<style>
    .task-container {
        max-width: 850px;
        margin: 20px auto;
        padding: 40px;
        background: #ffffff;
        border-radius: 15px;
        /* Using the soft shadow from our header design */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }

    .form-group { margin-bottom: 25px; }

    .form-label { 
        display: block; 
        font-weight: 700; 
        margin-bottom: 10px; 
        color: #1e293b; /* Matches sidebar navy */
        font-size: 0.95rem;
    }

    /* Standardized inputs to match TechSys design */
    .form-input, .form-textarea, .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 15px;
        background-color: #f8fafc;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        border-color: #00bcd4; /* Cyan focus */
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(0, 188, 212, 0.1);
    }

    .grid-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    /* Matches our header/button cyan theme */
    .btn-submit {
        width: 100%;
        background-color: #00bcd4;
        color: white;
        padding: 14px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-submit:hover { 
        background-color: #00acc1;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
    }

    .hint { 
        font-size: 12px; 
        color: #94a3b8; 
        font-weight: 400; 
        display: inline-block;
        margin-left: 5px;
    }

    .header-accent {
        width: 50px;
        height: 4px;
        background: #00bcd4;
        margin-bottom: 20px;
        border-radius: 2px;
    }


    .table-container {
        max-width: 1100px;
        margin: 40px auto;
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }
    
    .table-header {
        padding: 20px 30px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        background: #f8fafc;
        padding: 15px 20px;
        text-align: left;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
    }

    .custom-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #1e293b;
    }

    .btn-action {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        transition: all 0.2s;
        border: none;
    }

    .btn-edit { background: #e0f7fa; color: #00bcd4; }
    .btn-edit:hover { background: #00bcd4; color: white; }

    .btn-delete { background: #fee2e2; color: #ef4444; }
    .btn-delete:hover { background: #ef4444; color: white; }
    
    .badge-user {
        background: #f1f5f9;
        color: #475569;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        margin-right: 4px;
    }

    .btn-cancel {
        display: inline-block;
        margin-top: 10px;
        text-align: center;
        width: 100%;
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
    }
    .btn-cancel:hover { text-decoration: underline; }
</style>

<div class="task-container">
    <div style="margin-bottom: 35px;">
        <div class="header-accent"></div>
        <h2 style="margin: 0; color: #1e293b; font-weight: 800;">
            {{ isset($task) ? 'Edit Task' : 'Create & Assign Task' }}
        </h2>
        <p style="color: #64748b; margin-top: 8px;">
            {{ isset($task) ? 'Modify the details for this assignment.' : 'Organize your team by dispatching new assignments.' }}
        </p>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <form action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.assign') }}" method="POST">
        @csrf
        @if(isset($task))
            @method('PUT')
        @endif

       <div class="form-group">
            <label class="form-label"><i class="fas fa-edit text-cyan me-1"></i> Task Title</label>
            <input type="text" name="title" class="form-input" 
                   value="{{ old('title', $task->title ?? '') }}" 
                   placeholder="e.g. Monthly Server Maintenance" required>
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-align-left text-cyan me-1"></i> Task Description (optional)</label>
            <textarea name="description" rows="4" class="form-textarea" 
                      placeholder="Provide detailed instructions...">{{ old('description', $task->description ?? '') }}</textarea>
        </div>

        <div class="grid-layout">
            <div class="form-group">
                <label class="form-label"><i class="fas fa-calendar-alt text-cyan me-1"></i> Deadline</label>
                <input type="datetime-local" name="deadline" class="form-input" 
                       value="{{ old('deadline', isset($task) ? date('Y-m-d\TH:i', strtotime($task->deadline)) : '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-users text-cyan me-1"></i> Assign Employees 
                    <span class="hint">(Hold Ctrl to select multiple)</span>
                </label>
                <select name="employee_ids[]" id="employee-select" multiple class="form-select" style="height: 120px;" required>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" 
                            {{-- Check if user is already assigned to this task --}}
                            @if(isset($task) && $task->users->contains($employee->id)) selected @endif>
                            {{ $employee->name }} (ID: {{ $employee->id }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas {{ isset($task) ? 'fa-save' : 'fa-paper-plane' }} me-2"></i> 
            {{ isset($task) ? 'Update Assignment' : 'Confirm Assignment' }}
        </button>

        @if(isset($task))
            <a href="{{ route('tasks.assign.create') }}" class="btn-cancel">Cancel and Go Back</a>
        @endif
    </form>
</div>

<div class="table-container">
    <div class="table-header">
        <h4 style="margin: 0; color: #1e293b; font-weight: 800;">Recent Assignments</h4>
        <a href="{{ route('admin.tasks.status') }}" class="btn btn-sm btn-outline-info">
            <i class="fas fa-tasks me-1"></i> View Status Tracker
        </a>
    </div>
    
    <table class="custom-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Assigned To</th>
                <th>Deadline</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr>
                <td>
                    <div class="fw-bold">{{ $task->title }}</div>
                    <small class="text-muted">{{ Str::limit($task->description, 40) }}</small>
                </td>
                <td>
                    @foreach($task->users as $user)
                        <span class="badge-user">{{ $user->name }}</span>
                    @endforeach
                </td>
                <td>
                    <div class="small"><i class="far fa-clock text-cyan me-1"></i> {{ \Carbon\Carbon::parse($task->deadline)->format('d M, h:i A') }}</div>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn-action btn-edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('tasks.delete', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task? This will remove all associated employee assignments.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection