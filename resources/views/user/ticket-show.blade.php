@extends('user.layout.app')

@section('title', 'My Support Tickets | IT Management System')

@section('content')
<main id="main">
    <section class="py-5" style="background: #f1f5f9; min-height: 100vh;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5" data-aos="fade-down">
                <div>
                    <h2 class="fw-bold mb-1" style="color: #0f172a;">Support Tickets</h2>
                    <p class="text-muted small mb-0">Manage and track your active IT service requests.</p>
                </div>
                <a href="{{ route('support.show') }}" class="btn btn-primary px-4 py-2 shadow-sm" style="background: #224abe; border-radius: 10px; border: none;">
                    <i class="bi bi-plus-lg me-2"></i>New Ticket
                </a>
            </div>

            <div class="row g-4">
                @forelse($tickets as $ticket)
                <div class="col-xl-4 col-md-6" data-aos="fade-up">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 20px; transition: 0.3s;">
                        <div style="height: 6px; background: {{ $ticket->status == 'Complete' ? '#10b981' : '#f59e0b' }};"></div>
                        
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="avatar-sm bg-light rounded-3 p-2 text-center" style="width: 45px; height: 45px; background: rgba(56, 189, 248, 0.1) !important;">
                                    <i class="bi bi-ticket-perforated text-info fs-4"></i>
                                </div>
                                <span class="badge rounded-pill px-3 py-2" 
                                      style="font-size: 0.7rem; letter-spacing: 0.5px; 
                                             background: {{ $ticket->status == 'Complete' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(245, 158, 11, 0.1)' }}; 
                                             color: {{ $ticket->status == 'Complete' ? '#059669' : '#d97706' }}; border: 1px solid currentColor;">
                                    {{ strtoupper($ticket->status ?? 'Pending') }}
                                </span>
                            </div>

                            <h5 class="fw-bold mb-2" style="color: #1e293b;">{{ $ticket->support_type ?? 'General Support' }}</h5>
                            
                            <p class="text-muted small mb-4" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $ticket->issue_decription ?? $ticket->new_feature_description }}
                            </p>

                            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
        
                                <a href="{{ route('ticket.track', $ticket->id) }}" class="btn btn-outline-dark btn-sm fw-bold px-3" style="border-radius: 8px; border-color: #e2e8f0; color: #475569;">
                                    View Application <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <img src="https://illustrations.popsy.co/slate/empty-folder.svg" alt="No data" style="width: 200px;" class="mb-4">
                    <h5 class="text-muted">No applications submitted yet.</h5>
                </div>
                @endforelse
            </div>
        </div>
    </section>
</main>

<style>
    /* Card Hover Effect */
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    }
    .btn-outline-dark:hover {
        background: #0f172a;
        color: white !important;
        border-color: #0f172a;
    }
</style>
@endsection