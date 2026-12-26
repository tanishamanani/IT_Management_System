@extends('user.layout.app')

@section('title', 'Attendance | IT Management System')

@section('content')
<section id="career">
    <div class="card border-0 shadow-sm p-3 text-center"> <h4 class="fw-bold mb-2">Daily Attendance</h4> <div class="camera-container mb-2" style="position: relative; width: 300px; height: 300px; margin: 0 auto;">
            <video id="video" width="300" height="300" autoplay class="rounded-circle border border-4 border-info shadow-sm" style="object-fit: cover;"></video>
            <canvas id="canvas" width="300" height="300" style="display:none;"></canvas>
            <div class="scan-overlay"></div>
        </div>

        <p class="text-muted small mb-2">Position your face in the circle</p> <form id="attendance-form">
            @csrf
            <input type="hidden" name="image" id="image-input">
            <button type="button" id="capture-btn" class="btn btn-info text-white px-5 rounded-pill shadow">
                <i class="bi bi-camera-fill me-2"></i> Mark Attendance
            </button>
        </form>
    </div>
</section>
@endsection

@section('scripts')
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('capture-btn');
    const imageInput = document.getElementById('image-input');

    // 1. Access Camera
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { alert("Please allow camera access."); });

    // 2. Capture and Send
    captureBtn.addEventListener('click', () => {
        // Disable button to prevent double clicks
        captureBtn.disabled = true;
        captureBtn.innerHTML = "Processing...";

        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, 300, 300);
        const imageData = canvas.toDataURL('image/png');

        // 3. Stop the camera light immediately
        const stream = video.srcObject;
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }

        // 4. Fetch (AJAX)
        fetch("{{ route('attendance.store') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({ image: imageData })
        })
        .then(response => {
            if (response.ok) {
                alert("Attendance Marked! Redirecting back to Reporting Page!");
                window.location.href = "{{ route('attendance.index') }}"; 
            } else {
                alert("Error marking attendance. Please try again.");
                location.reload(); // Restart camera if failed
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Something went wrong.");
        });
    });
</script>
@endsection
