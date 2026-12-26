@extends('user.layout.app')

@section('title', 'Career Opportunities | IT Management System')

@section('styles')
<style>
   
    #career { background: #f8fafc; padding: 100px 0; }
    #career h2 { color: #0f172a; font-weight: 800; letter-spacing: -1px; }
    .section-line { width: 50px; height: 5px; background: #38bdf8; margin: 15px auto; border-radius: 10px; }
    .job-card { border: 1px solid #e2e8f0; border-radius: 20px; background: #ffffff !important; transition: all 0.4s ease; position: relative; overflow: hidden; }
    .job-card:hover { background: #0f172a !important; transform: translateY(-12px); box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); border-color: #0f172a; }
    .card-header-tech { background: transparent; padding: 2rem 1.5rem 0.5rem; border: none; }
    .card-title { font-weight: 800; color: #0f172a; font-size: 1.3rem; transition: color 0.3s ease; }
    .job-description { color: #475569; font-size: 0.9rem; transition: color 0.3s ease; }
    .job-meta { font-size: 0.85rem; color: #64748b; display: flex; align-items: center; gap: 12px; margin-bottom: 1rem; transition: color 0.3s ease; }
    .tech-icon { color: #38bdf8; transition: color 0.3s ease; }
    .job-card:hover .card-title { color: #ffffff !important; }
    .job-card:hover .job-description { color: rgba(255, 255, 255, 0.8) !important; }
    .job-card:hover .job-meta { color: #ffffff !important; }
    .job-card:hover .tech-icon { color: #38bdf8 !important; }
    .apply-btn { background: #f1f5f9; color: #0f172a !important; border-radius: 10px; padding: 12px; font-weight: 700; width: 100%; text-align: center; text-decoration: none; display: block; transition: all 0.3s ease; }
    .job-card:hover .apply-btn { background: #38bdf8; color: #ffffff !important; }
    .filter-section { background: #ffffff; padding: 20px; border-radius: 20px; border: 1px solid #e2e8f0; margin-bottom: 40px; }
    .search-input { border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 15px; }
    .search-input:focus { border-color: #38bdf8; box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.1); }
    .btn-filter { background: #0f172a; color: white; border-radius: 10px; font-weight: 600; padding: 10px 25px; transition: 0.3s; }
    .btn-filter:hover { background: #38bdf8; color: white; }
</style>
@endsection

@section('content')

<section id="career">
    <div class="container">

        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="mb-2">Career Opportunities</h2>
            <div class="section-line"></div>
            <p class="text-muted">Join TechSys and help us build the future of IT management.</p>
        </div>

        <div class="filter-section shadow-sm" data-aos="fade-up">
            <form action="{{ route('careers.jobs') }}" method="GET" class="row g-3">
                <div class="col-lg-5 col-md-4">
                    <input type="text" name="search" class="form-control search-input" placeholder="Search job titles..." value="{{ request('search') }}">
                </div>
                <div class="col-lg-4 col-md-4">
                   
                 <select name="category" class="form-control" required>
                            <option value="">-- Select Category --</option>
                                    @foreach($existingCategories as $cat)
                                         <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-4">
                    <button type="submit" class="btn btn-filter w-100">
                        <i class="bi bi-search me-2"></i> Find Jobs
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            {{-- FIX: Using forelse instead of foreach to support the @empty block --}}
            @forelse($jobs as $job)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="card h-100 job-card">
                        <div class="card-header-tech">
                            <h5 class="card-title text-center">{{ $job->title }}</h5>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="job-meta justify-content-center">
                                <span><i class="bi bi-people-fill tech-icon"></i> <strong>{{ $job->positions }}</strong> Openings</span>
                                <span><i class="bi bi-clock-fill tech-icon"></i> {{ $job->job_type }}</span>
                            </div>
                            
                            <p class="job-description text-center">{{ Str::limit($job->description, 120) }}</p>
                            
                           <div class="mt-auto">
                                @auth
                                    <a href="{{ route('career.create', $job->id) }}" class="apply-btn">
                                        Apply for Position
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="apply-btn" onclick="return confirm('You must register an account first to apply. Would you like to go to the registration page?')">
                                        Register to Apply
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h5 class="text-muted">No jobs found matching your criteria.</h5>
                    <a href="{{ route('careers.jobs') }}" class="text-info text-decoration-none">Clear Filters</a>
                </div>
            @endforelse {{-- FIX: Changed from endforeach to endforelse --}}
        </div>

    </div>
</section>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 800, once: true });
    });
</script>
@endsection