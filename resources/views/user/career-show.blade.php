@extends('user.layout.app')

@section('title', 'Career Applications | IT Management System')

@section('content')
<div class="container my-5 py-5">

    <h3 class="mb-4 text-dark fw-bold">Your Career Applications</h3>

    <style>
        body {
            background: #ffffff;
        }

        /* ===========================
           UNIQUE DUAL COLOR CARD
        ============================ */
        .circle-card {
            position: relative;
            border-radius: 22px;
            padding: 28px;
            height: 100%;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: #ffffff;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 18px 40px rgba(79, 84, 200, 0.35);
        }

        .circle-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(79, 84, 200, 0.55);
        }

        /* Decorative circles */
        .circle-card::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 160px;
            height: 160px;
            background: rgba(255, 255, 255, 0.18);
            border-radius: 50%;
        }

        .circle-card::after {
            content: '';
            position: absolute;
            bottom: -70px;
            left: -70px;
            width: 200px;
            height: 200px;
            background: rgba(0, 0, 0, 0.08);
            border-radius: 50%;
        }

        .circle-card h5 {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 8px;
            position: relative;
            z-index: 2;
        }

        .circle-card p {
            font-size: 0.95rem;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        /* Status pill */
        .status-pill {
            display: inline-block;
            padding: 6px 14px;
            font-size: 0.8rem;
            border-radius: 50px;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .status-selected {
            background: #22c55e;
            color: #ffffff;
        }

        .status-pending {
            background: #facc15;
            color: #000000;
        }

        /* Button */
        .card-btn {
            margin-top: 18px;
            width: 100%;
            border: none;
            border-radius: 14px;
            padding: 10px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            backdrop-filter: blur(6px);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .card-btn:hover {
            background: rgba(255, 255, 255, 0.45);
            color: #000;
        }

        .icon {
            margin-right: 6px;
        }
    </style>

    <div class="row g-4">
        @forelse($applications as $app)
            <div class="col-lg-4 col-md-6">
                <div class="circle-card">
                    <h5>{{ $app->job->title ?? 'Job Not Found' }}</h5>

                    <p>
                        <i class="bi bi-person icon"></i>
                        Applied by: {{ $app->entry_by }}
                    </p>

                    <span class="status-pill {{ $app->status == 'selected' ? 'status-selected' : 'status-pending' }}">
                        {{ ucfirst($app->status ?? 'pending') }}
                    </span>

                    <button class="card-btn">
                        <i class="bi bi-eye"></i> View Application
                    </button>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No applications submitted yet.</div>
            </div>
        @endforelse
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection
