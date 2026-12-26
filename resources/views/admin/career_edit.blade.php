@extends('admin.layout.app')

@section('title', 'Career Application Update Update Form')

@section('page-title', 'Career Application Update Update Form')

@section('content')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            background: #f2f5f7;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h3 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #343a40;
        }
        .submit-btn {
            background: #198754;
            color: white;
            font-weight: 500;
        }
        .submit-btn:hover {
            background: #157347;
        }
    </style>
</head>


<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">Career Application Update Form</h4>
                </div>

                <div class="card-body">

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ isset($career) ? route('career.update', $career->id) : route('career.store') }}"
                          method="POST">
                        @csrf

                        @if(isset($career))
                            @method('PUT')
                        @endif

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $career->name ?? '') }}"
                                   placeholder="Enter your name"
                                   required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $career->email ?? '') }}"
                                   placeholder="Enter your email"
                                   required>
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <input type="text"
                                   name="content"
                                   class="form-control"
                                   value="{{ old('content', $career->content ?? '') }}"
                                   placeholder="Enter content"
                                   required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control"
                                      placeholder="Enter description">{{ old('description', $career->description ?? '') }}</textarea>
                        </div>

                        <!-- Job ID Dropdown -->
                        <div class="mb-3">
                            <label class="form-label">Select Job</label>
                            <select name="job_id" class="form-select" required>
                                <option value="">-- Select Job --</option>
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}"
                                        {{ old('job_id', $career->job_id ?? '') == $job->id ? 'selected' : '' }}>
                                        {{ $job->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">
                                Update Application
                            </button>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
