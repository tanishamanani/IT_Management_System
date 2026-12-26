@extends('user.layout.app')

@section('title', 'Tasks assigned Page | IT Management System')

@section('content')

<style>
    .dashboard-container { max-width: 1000px; margin: 30px auto; font-family: sans-serif; }
    .task-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .task-table th, .task-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
    .task-table th { background-color: #f8fafc; color: #64748b; text-transform: uppercase; font-size: 12px; }
    .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    .status-seen { background: #e2e8f0; color: #475569; }
    .status-ongoing { background: #dbeafe; color: #2563eb; }
    .status-completed { background: #dcfce7; color: #166534; }
    .update-btn { padding: 6px 12px; background: #4f46e5; color: white; border: none; border-radius: 4px; cursor: pointer; }
</style>

<div class="dashboard-container">
    <h2>My Assigned Tasks</h2>
    <table class="task-table">
        <thead>
            <tr>
                <th>Task Title</th>
                <th>Deadline</th>
                <th>My Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr>
                <td>
                    <strong>{{ $task->title }}</strong>
                    <div style="font-size: 12px; color: #666;">{{ Str::limit($task->description, 50) }}</div>
                </td>
                <td>{{ $task->deadline->format('d M, Y H:i') }}</td>
                <td>
                    <span class="status-badge status-{{ $task->pivot->status }}">
                        {{ strtoupper($task->pivot->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('employee.tasks.show', $task->id) }}" class="update-btn">View & Update</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection