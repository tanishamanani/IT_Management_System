@extends('user.layout.app')

@section('title', 'Request Leave | IT Management System')

@section('content')

<style>
    #leave-portal {
        background: #f8fafc;
        padding: 100px 0;
        font-family: 'Inter', sans-serif;
    }

    /* Fly-in Logic */
    .leave-animate {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .animate-in {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }

    .leave-card {
        border: none !important;
        border-radius: 24px !important;
        background: #ffffff !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08) !important;
        overflow: hidden;
    }

    .card-header-tech {
        background: #0f172a !important; /* Deep Navy */
        padding: 2.5rem !important;
        color: white;
    }

    .card-header-tech h4 {
        color: #38bdf8; /* Cyan */
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    /* Professional Radio Tiles */
    .leave-type-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .type-radio { display: none; }

    .type-label {
        padding: 15px 10px;
        text-align: center;
        background: #f1f5f9;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        color: #64748b;
        border: 2px solid transparent;
        transition: 0.3s;
        font-size: 0.85rem;
    }

    .type-radio:checked + .type-label {
        background: #ffffff;
        border-color: #38bdf8;
        color: #0ea5e9;
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.15);
    }

    /* Form Elements */
    .form-label {
        font-weight: 700;
        color: #334155;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .form-control {
        border: 2px solid #f1f5f9 !important;
        border-radius: 14px !important;
        padding: 12px !important;
        background: #f8fafc !important;
    }

    .form-control:focus {
        background: #ffffff !important;
        border-color: #38bdf8 !important;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1) !important;
    }

    .btn-submit-tech {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 14px !important;
        padding: 16px !important;
        font-weight: 800 !important;
        transition: 0.4s !important;
    }

    .btn-submit-tech:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(56, 189, 248, 0.3) !important;
        background: #38bdf8 !important;
    }
</style>

<section id="leave-portal">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 leave-animate" id="leaveTarget">

                <div class="card leave-card">
                    <div class="card-header-tech text-center">
                        <h4 class="mb-1">LEAVE APPLICATION</h4>
                        <p class="mb-0 text-white-50 small">Submit your absence request to the HR department</p>
                    </div>

                    <div class="card-body p-4 p-lg-5">
                        
                        {{-- Alert Messages --}}
                        @if(session()->has('success'))
                            <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{route('leave.leave_store') }}" method="POST" enctype="multipart/form-data" id="leaveForm">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">Select Leave Category</label>
                                <div class="leave-type-group">
                                    <input type="radio" name="type" value="casual" id="casual" class="type-radio" {{ old('type') == 'casual' ? 'checked' : '' }} required>
                                    <label for="casual" class="type-label">Casual</label>

                                    <input type="radio" name="type" value="emergency" id="emergency" class="type-radio" {{ old('type') == 'emergency' ? 'checked' : '' }}>
                                    <label for="emergency" class="type-label">Emergency</label>

                                    <input type="radio" name="type" value="medical" id="medical" class="type-radio" {{ old('type') == 'medical' ? 'checked' : '' }}>
                                    <label for="medical" class="type-label">Medical</label>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Frequency</label>
                                    <select name="frequency" class="form-control" required>
                                        <option value="full_time">Full Day</option>
                                        <option value="part_time">Half Day / Part Time</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Attachment (Optional)</label>
                                    <input type="file" name="photo" class="form-control" accept="image/*">
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Reason for Leave</label>
                                <textarea name="message" rows="4" class="form-control" placeholder="Briefly explain the reason for your leave request..." required>{{ old('message') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn-submit-tech" id="btnSubmit">
                                    SEND APPLICATION <i class="bi bi-paper-plane-fill ms-2"></i>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if jQuery is loaded, if not, use vanilla JS
    const target = document.getElementById('leaveTarget');
    if (target) {
        setTimeout(() => {
            target.classList.add('animate-in');
        }, 150);
    }

    // Form processing state
    const form = document.getElementById('leaveForm');
    if (form) {
        form.addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            btn.innerHTML = 'SUBMITTING...';
            btn.disabled = true;
        });
    }
});
</script>

@endsection