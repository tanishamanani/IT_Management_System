@extends('admin.layout.app')

@section('title', 'Task Status Tracker')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; font-weight: 800;">Employee Task Status</h2>
        <a href="{{ route('tasks.assign.create') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to Assignments
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 border-0">Employee</th>
                        <th class="border-0">Task Title</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Completed At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignments as $assign)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                               
                                <div>
                                    <div class="fw-bold">{{ $assign->user->name }}</div>
                                    <small class="text-muted">ID: {{ $assign->user_id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $assign->task->title }}</td>
                        <td>
                            @if($assign->status == 'completed')
                                <span class="badge bg-success-subtle text-success px-3 py-2">Completed</span>
                            @elseif($assign->status == 'pause')
                                <span class="badge bg-info-subtle text-info px-3 py-2">Pause</span>
                            @elseif($assign->status == 'ongoing')
                                <span class="badge bg-info-subtle text-info px-3 py-2">In Progress</span>
                            @elseif($assign->status == 'seen')
                                <span class="badge bg-info-subtle text-info px-3 py-2">Seen</span>    
                            @else
                                <span class="badge bg-warning-subtle text-warning px-3 py-2">Pending</span>
                            @endif
                        </td>
                        <td class="text-muted">
                            {{ $assign->completed_at ? \Carbon\Carbon::parse($assign->completed_at)->diffForHumans() : '---' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection