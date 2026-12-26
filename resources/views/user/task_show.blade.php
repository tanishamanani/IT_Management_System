@extends('user.layout.app')

@section('title', 'Tasks assigned Page | IT Management System')

@section('content')

<style>
    .task-card { max-width: 600px; margin: 40px auto; padding: 25px; border: 1px solid #ddd; border-radius: 10px; font-family: sans-serif; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .status-section { background: #f9fafb; padding: 20px; border-radius: 8px; margin-top: 20px; }
    .form-select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
    .btn-save { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
    .btn-save:hover { background: #059669; }
    .back-link { display: inline-block; margin-bottom: 20px; color: #4f46e5; text-decoration: none; }
</style>

<div class="task-card">
    <a href="{{ route('employee.dashboard') }}" class="back-link">← Back to Task Page</a>
    
    <h1>{{ $task->title }}</h1>
    <p style="color: #666; line-height: 1.6;">{{ $task->description }}</p>
    
    <hr>
    
    <div class="status-section">
        <h3>Update My Status</h3>
        <p>Current Status: <strong>{{ strtoupper($task->pivot->status) }}</strong></p>

        <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <label>Change Status to:</label>
            <select name="status" class="form-select">
                <option value="seen" {{ $task->pivot->status == 'seen' ? 'selected' : '' }}>Seen</option>
                <option value="ongoing" {{ $task->pivot->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                <option value="pause" {{ $task->pivot->status == 'pause' ? 'selected' : '' }}>Pause</option>
                <option value="completed" {{ $task->pivot->status == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>

            <button type="submit" class="btn-save">Save Progress</button>
        </form>
    </div>
</div>

@endsection