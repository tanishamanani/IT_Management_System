@extends('admin.layout.app')

@section('title', 'User Management')

@section('page-title', 'User Management')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold text-navy mb-0">Manage TechSys Users</h3>
            <p class="text-muted small">Update roles, reset passwords, or remove accounts.</p>
        </div>
        
        <div class="col-md-6">
            <form action="{{ route('admin.users') }}" method="GET">
    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border">
        <span class="input-group-text border-0 bg-white ps-3">
            <i class="bi bi-search text-muted"></i>
        </span>
        
        <input type="text" name="search" class="form-control border-0" 
               placeholder="Search..." 
               value="{{ request('search') }}"> 
        
        @if(request('search'))
            <a href="{{ route('admin.users') }}" class="btn btn-white border-0 d-flex align-items-center">
                <i class="bi bi-x-circle-fill text-secondary"></i>
            </a>
        @endif
        
        <button class="btn btn-primary px-4" type="submit">Search</button>
    </div>
</form>
        </div>
    </div>


    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">User Details</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center">Security</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
    @forelse($users as $user)
    <tr>
        <td class="ps-4">
            <div class="d-flex align-items-center">
              
                <div>
                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                    <div class="small text-muted" style="font-size: 0.7rem;">{{ $user->email }}</div>
                </div>
            </div>
        </td>
        <td>
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf @method('PATCH')
                <select name="role" onchange="this.form.submit()" class="form-select form-select-sm border-0 bg-light rounded-pill px-3" style="width: 120px;">
                    <option value="0" {{ $user->role == 0 ? 'selected' : '' }}>User</option>
                    <option value="1" {{ $user->role == 1 ? 'selected' : '' }}>Employee</option>
                    <option value="2" {{ $user->role == 2 ? 'selected' : '' }}>HR</option>
                    <option value="3" {{ $user->role == 3 ? 'selected' : '' }}>Admin</option>
                </select>
            </form>
        </td>
        <td>
            <form action="{{ route('admin.users.status', $user) }}" method="POST">
                @csrf
                @if($user->status)
                    <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3" style="font-size: 0.7rem;">
                        <i class="bi bi-check-circle me-1"></i> Active
                    </button>
                @else
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3" style="font-size: 0.7rem;">
                        <i class="bi bi-slash-circle me-1"></i> Blocked
                    </button>
                @endif
            </form>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#resetModal{{ $user->id }}">
                <i class="bi bi-key-fill text-warning me-1"></i> Reset
            </button>
        </td>
        <td class="text-end pe-4">
            <div class="d-flex justify-content-end gap-2">
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger px-3 rounded-pill" 
                            onclick="return confirm('Delete {{ $user->name }} permanently?')">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
            </div>

            <div class="modal fade text-start" id="resetModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <form action="{{ route('admin.users.manualReset', $user) }}" method="POST">
                            @csrf
                            <div class="modal-header border-0 pb-0">
                                <h5 class="fw-bold">Set New Password</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body py-4">
                                <p class="text-muted small mb-3">Updating password for <strong>{{ $user->email }}</strong></p>
                                <p class="text-muted small mb-3">New Password must be 6-18 characters with Atleast One Digit and special charachter!</p>
                                <div class="form-group">
                                    <label class="small fw-bold mb-2">NEW PASSWORD</label>
                                    <input type="text" name="new_password" class="form-control rounded-3" placeholder="Enter New Password" required>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Update Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center py-5">
            <p class="text-muted">No users found.</p>
        </td>
    </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection