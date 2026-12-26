<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <!-- Bootstrap CSS (REQUIRED) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-admin.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">

   <style>

    /* Force body to be a flex container for sidebar/content side-by-side */
        body {
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        /* Main Content Wrapper - THIS FIXES THE HEADER FIT */
        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: var(--sidebar-width); /* Default margin */
            transition: margin-left 0.3s ease;
            min-width: 0;
        }

      
/* ====== SIDEBAR DYNAMICS ====== */

  /* Fixed Sidebar height */
.sidebar {
            height: 100vh;
            position: fixed;
            z-index: 1050;
        }
.sidebar.collapsed .logo-text, 
.sidebar.collapsed .logo-container span,
.sidebar.collapsed a span {
    display: none !important; /* Forces text to hide */
}

.sidebar.collapsed .logo-container {
    justify-content: center;
    width: 100%;
}

.sidebar.collapsed .sidebar-logo {
    flex-direction: column;
    gap: 15px;
}

/* ====== HAMBURGER STYLING ====== */
.hamburger-icon {
    cursor: pointer;
    color: #00bcd4; /* Cyan color */
    font-size: 1.2rem;
    padding: 5px 8px;
    border-radius: 4px;
    transition: background 0.2s;
}

.hamburger-icon:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* ====== ICON SPACING ====== */
.sidebar a i {
    min-width: 35px; /* Ensures icons align vertically */
    font-size: 1.1rem;
    color: #00bcd4;
}

.sidebar.collapsed a {
    justify-content: center;
    padding: 15px 0;
}

.sidebar.collapsed a i {
    margin: 0;
}
/* When sidebar is collapsed, reduce margin */
        #sidebar.collapsed ~ .content {
            margin-left: var(--sidebar-collapsed) !important;
        }


/* ====== HEADER INTEGRATION FIX ====== */
.main-header {
    border: none !important;
    background-color: #ffffff !important;
    margin-left:0 !important; !important; /* Sync with sidebar */
    margin-top: 0 !important;
    height: 60px;
    width: 100%;
    display: flex;
    align-items: center;
    transition: margin-left 0.3s ease !important;
    z-index: 1001;
}

/* Adjust header when sidebar is collapsed */
#sidebar.collapsed ~ .content .main-header {
    margin-left: var(--sidebar-collapsed) !important;
}

/* Remove default AdminLTE margins that might break layout */
.content-wrapper, .main-footer, .main-header {
    margin-left: var(--sidebar-width);
}

/* Breadcrumb-style Dashboard text */
.text-cyan {
    color: #00bcd4 !important;
}

/* Ensure the content area background matches your screenshot */
.content {
    background-color: #f4f6f9;
    min-height: 100vh;
}


</style>

</head>
<body class="hold-transition">

@if(session('logout_success'))
<script>
    alert("{{ session('logout_success') }}");
</script>

@endif

<!-- Sidebar -->
@include('admin.layout.sidebar')

<!-- Main Content -->
<div class="content">

    <!-- Header -->
    @include('admin.layout.header')

    <!-- Success Alert -->
    <main class="p-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

        @yield('content')
    </main>

    <!-- Footer -->
    @include('admin.layout.footer')

</div>


<!-- Bootstrap JS (REQUIRED) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).ready(function() {
        // Toggle Sidebar
        $(document).on('click', '#toggleSidebar', function() {
            $('#sidebar').toggleClass('collapsed');
            
            // Save to LocalStorage
            if ($('#sidebar').hasClass('collapsed')) {
                localStorage.setItem('sidebar-state', 'collapsed');
            } else {
                localStorage.setItem('sidebar-state', 'expanded');
            }
        });

        // Load saved state
        if (localStorage.getItem('sidebar-state') === 'collapsed') {
            $('#sidebar').addClass('collapsed');
        }
    });
</script>
@yield('scripts')
@stack('js')

</body>
</html>

