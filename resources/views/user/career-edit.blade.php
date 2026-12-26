@extends('user.layout.app')

@section('content')
<div class="container py-5">
    <div class="feature-card border-cyan-top h-auto mx-auto" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="text-cyan fw-bold mb-0">Update Application: {{ $application->position_name }}</h5>
            <span class="badge bg-warning text-dark">PENDING STATUS</span>
        </div>

        <form action="{{ route('user.career.update', $application->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control border-cyan bg-light" value="{{ $application->name }}">
                </div>
                <div class="col-md-6">
                    <label class="text-muted small fw-bold">Contact Number</label>
                    <input type="text" name="phone" class="form-control border-cyan bg-light" value="{{ $application->phone }}">
                </div>
                <div class="col-12">
                    <label class="text-muted small fw-bold">Update Cover Letter / Notes</label>
                    <textarea name="notes" class="form-control border-cyan bg-light" rows="4">{{ $application->notes }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-info text-white px-4">Save Changes</button>
                <a href="{{ route('career.history') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
    .border-cyan { border: 1.5px solid #38bdf8 !important; border-radius: 12px; }
    .bg-light { background: rgba(241, 245, 249, 0.5) !important; }
</style>
@endsection