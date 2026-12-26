<!-- Test Mail -->

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Test Email Form! The Name input one -->
<form method="POST" action="{{ url('/send-email') }}">
    @csrf

    <input type="email" name="email" placeholder="Enter email" required>
    <input type="text" name="name" placeholder="Enter name" required>

    <button type="submit" >Send Email</button>
    <a href="{{ url('/manual-password') }}">Send Email</a>
</form>

