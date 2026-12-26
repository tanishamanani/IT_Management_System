@extends('user.layout.app')

@section('title', 'Edit Application')

@section('content')

<style>
    .main-content {
        background: #f4f7fe;
        min-height: 100vh;
        padding-top: 80px;
    }
    .card-edit {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }
    .card-header-custom {
        background: #4f46e5; /* TechSys Indigo */
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
    }
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    .form-control, .form-select {
        border-radius: 8px;
        padding: 12px;
        border: 1px solid #d1d5db;
    }
    .form-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }
    .btn-update {
        background: #4f46e5;
        border: none;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
        transition: 0.3s;
    }
    .btn-update:hover {
        background: #4338ca;
        transform: translateY(-1px);
    }
    .resume-preview {
        background: #f9fafb;
        padding: 10px;
        border-radius: 8px;
        border: 1px dashed #d1d5db;
        display: inline-block;
        margin-top: 5px;
    }
</style>


<div class="main-content container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">


        <div id="alert-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>
            <div class="card card-edit">
                <div class="card-header card-header-custom text-center">
                    <h4 class="mb-0">Edit Your Application</h4>
                    <p class="small mb-0 opacity-75">Update your details for the {{ $application->job->title ?? 'selected' }} position</p>
                </div>

                <div class="card-body p-4 p-lg-5">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.career.update', $application->id) }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" 
                                       value="{{ old('name', $application->name) }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" 
                                       value="{{ old('email', $application->email) }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Application Summary</label>
                            <input type="text" name="content" class="form-control" 
                                   value="{{ old('content', $application->content) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Cover Letter / Message</label>
                            <textarea name="description" rows="4" class="form-control" 
                                      placeholder="Why should we hire you?">{{ old('description', $application->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Update Resume (PDF/DOCX)</label>
                            <input type="file" name="resume" class="form-control">
                            
                            @if($application->resume)
                            <div class="resume-preview mt-2">
                                <small class="text-muted">Current file:</small>
                                <a href="{{ asset('storage/' . $application->resume) }}" target="_blank" class="text-primary text-decoration-none ms-1">
                                    <i class="bi bi-file-earmark-pdf"></i> View Submitted Resume
                                </a>
                            </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">Position Applied For</label>
                            <select name="job_id" class="form-select bg-light" disabled>
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}" {{ $application->job_id == $job->id ? 'selected' : '' }}>
                                        {{ $job->title }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="job_id" value="{{ $application->job_id }}">
                            <small class="text-muted italic">Position cannot be changed once applied.</small>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-update text-white">
                                Save Changes
                            </button>
                            <a href="{{ route('user.applications') }}" class="btn btn-link text-muted mt-2">Cancel and Go Back</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        setTimeout(function(){
            $('.alert').fadeOut('slow');
        }, 4000);
    });
</script>
@endsection