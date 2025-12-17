<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('image/bustros.jpg') }}" type="image/jpeg">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Bustros</title>
</head>
<body>
    
<nav class="sidebar">
    <div class="sidebar-image-container">
        <img src="{{ asset('image/Avatar.jpg') }}" alt="User Icon" class="img-fluid rounded-circle" style="width: 80px; height: 80px;">
        
        <!-- Display the logged-in user's username and email -->
        @if(isset($admin))
            <p class="sidebar-user-adminname">{{ $admin->username ?? 'Administration' }}</p>
            <p class="sidebar-user-email">{{ $admin->email ?? 'Admin@gmail.com' }}</p>
        @else
            <p class="sidebar-user-adminname">Administration</p>
            <p class="sidebar-user-email">Admin@gmail.com</p>
        @endif
        <hr class="sidebar-image-underline">
    </div>
    
    <ul class="nav flex-column flex-grow-1">
        <li class="nav-item">
            <a class="nav-link {{ request()->is('Sidebar.dashboard') ? 'active' : '' }}" href="{{ route('Sidebar.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
         <li class="nav-item">
            <a class="nav-link {{ request()->is('Sidebar.admin') ? 'active' : '' }}" href="{{ route('Sidebar.admin') }}">
                <i class="fas fa-user"></i> Admin Profile
            </a>
        </li>
    
        {{-- <li class="nav-item">
            <a class="nav-link {{ request()->is('register') ? 'active' : '' }}" href="{{ route('register') }}">
                <i class="fas fa-user-plus"></i> Registration
            </a>
        </li> --}}
       
        {{-- <li class="nav-item">
            <a class="nav-link {{ request()->is('plan') ? 'active' : '' }}" href="{{ route('plan') }}">
                <i class="fas fa-credit-card"></i> Plan
            </a>
        </li> --}}
        
        <li class="nav-item">
            <a class="nav-link {{ request()->is('payment') ? 'active' : '' }}" href="{{ route('payment') }}">
                <i class="fas fa-credit-card"></i> Payments
            </a>
        </li>
         
        <li class="nav-item">
            <a class="nav-link {{ request()->is('member') ? 'active' : '' }}" href="{{ route('member') }}">
                <i class="fas fa-user"></i> Member
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('report') ? 'active' : '' }}" href="{{ route('report') }}">
                <i class="fas fa-file-alt"></i> Payment History
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('technician') ? 'active' : '' }}" href="{{ route('technician') }}">
                <i class="fas fa-file-alt"></i> Technician
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('applicants') ? 'active' : '' }}" href="{{ route('applicants') }}">
                <i class="fas fa-file-alt"></i> Applicants
            </a>
        </li>
    </ul>

    <div class="mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</nav>

<div class="content">
    @yield('content')
</div>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .btn-logout {
        background-color: #020947 !important; 
        color: white;
        border: none;
        padding: 10px;
        cursor: pointer;
        width: 100%;
        text-align: left;
        padding-left: 25px;
    }

    .btn-logout:hover {
        background-color: #495057;
        padding-left: 10px;
        transition: 0.3s;
        padding-left: 35px;
        color: white;
    }

    .sidebar {
        width: 250px;
        height: 100vh;
        background-color: #020947;
        padding-top: 20px;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        font-size: 20px;
        font-weight: bold;
        color: #fff;
        text-align: center;
        margin-bottom: 30px;
    }

    .nav {
        flex-grow: 1;
        list-style-type: none;
        padding-left: 0; 
    }

    .nav-item {
        margin-bottom: 5px;
    }

    .nav-link {
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        padding: 10px;
        padding-left: 25px;
    }

    .nav-link i {
        margin-right: 10px;
    }

    .nav-link:hover {
        background-color: #495057;
        padding-left: 10px;
        transition: 0.3s;
        padding-left: 35px;
        color: white;
    }

    .nav-link.active {
        font-weight: bold;
        padding-left: 25px;
        transition: 0.3s;
        background-color: #495057;
    }
    
    .sidebar-image-container {
        text-align: center;
        margin-bottom: 20px;
    }

    .sidebar-image-underline {
        width: 80%;
        border: 0;
        border-top: 2px solid #fff; 
        margin: 10px auto; 
    }

    .sidebar-user-adminname{
        color: white;
        font-size: 20px;
    }

    .sidebar-user-email{
        color: white;
        font-size: 17px;
    }

    .content {
        margin-left: 260px; 
        padding: 20px;
        background-color: #f8f9fa;
        height: 100vh; 
        overflow-y: auto; 
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {

            if (link.href === window.location.href) {
                link.classList.add('active'); 
            }
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>