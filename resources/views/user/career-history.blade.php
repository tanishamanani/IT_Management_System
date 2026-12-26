@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Applied Positions</h3>
            <p class="text-muted small">Track your progress in the TechSys recruitment journey.</p>
        </div>
        <a href="{{ url('/job-process') }}" class="btn btn-outline-info px-4 shadow-sm" style="border-radius: 10px; font-weight: 600;">
            <i class="bi bi-info-circle me-2"></i>How Hiring Works
        </a>
    </div>
    <div class="feature-card h-auto border-0 shadow-sm p-4" style="background: white; border-radius: 20px;">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th class="border-0">Position</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Applied On</th>
                        <th class="border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                    <tr>
                        <td class="fw-bold" style="color: #0f172a;">{{ $app->position_name }}</td>
                        <td>
                            @php
                                // Mapping your specific status styles
                                $statusStyle = [
                                    'pending'    => 'bg-warning text-dark',
                                    'interview'  => 'bg-info text-white',
                                    'onboarding' => 'bg-secondary text-white',
                                    'selected'   => 'bg-success text-white',
                                    'reject'     => 'bg-danger text-white',
                                ];
                                $badgeClass = $statusStyle[$app->status] ?? 'bg-light text-muted';
                            @endphp

                            <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill" style="font-size: 0.75rem;">
                                {{ strtoupper($app->status) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $app->created_at ?? 'N/A' }}</td>
                      <td class="text-end">
                            @if($app->status == 'pending')
                                <a href="{{ route('career.edit', $app->id) }}" class="btn btn-sm btn-light text-primary me-2 fw-bold">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('career.delete', $app->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger fw-bold" onclick="return confirm('Withdraw application?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small italic">
                                    <i class="bi bi-lock-fill me-1"></i>Under Review
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection