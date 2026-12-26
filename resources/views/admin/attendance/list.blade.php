@extends('admin.layout.app')

@section('content')
<div class="container mt-4">
    <div class="card border-0 shadow-sm p-4">
        <h4 class="fw-bold mb-4 text-navy">Employee Attendance Directory</h4>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Employee Name</th>
                        <th>Email</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                    <tr>
                        <td class="fw-bold">{{ $emp->name }}</td>
                        <td>{{ $emp->email }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.attendance.show', $emp->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                <i class="bi bi-calendar3"></i> View Full History
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection