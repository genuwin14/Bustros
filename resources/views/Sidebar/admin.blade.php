@extends('Sidebar.sidebar')

@section('content')

<style>

    .card {
        background-color: #f6f5fa;
        border-radius: 8px;
    }

    .form-control {
        background-color: #f0f0f0;
    }

    .btn-primary, .btn-outline-primary, .btn-outline-secondary {
        border-radius: 20px;
    }

    .admin {
        width: 500px;
        height: 440px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between; 
        background-color: white;
    }

    .admin img {
        width: 120px; 
        height: 120px; 
        border-radius: 50%; 
    }

    .register {
        margin-left: -40px;
        width: 600px;
        background-color: white;
        height: auto; /* Automatically adjusts to fit content */
    }


    /* .setpassword {
        margin-left: 545px;
        width: 600px;
        margin-top: -80px;
        background-color: white;
    } */
    .registerbutton{
        width: 510px;
    }
    .save{
        margin-right: 10px;
        background-color: #020947;
        border: none;
    }
    h3{
        color: #020947 !important;
        font-weight: 500;
    }
    .text-center{
        margin-top: 40px;
    }
    .newadmin{
        background-color: #020947;
        border: none;
    }

    .text-primary{
        font-weight: bold;
        color: #020947 !important;
    }
    /* .notification-container {
        position: absolute; 
        right: 0; 
        top: 10px; 
        padding: 10px; 
        margin-right: 90px;
    }

    .notification-icon {
        font-size: 40px; 
        color: #000; 
    } */

    .information-container {
        margin-top: 60px; 
    }

    .information {
        font-weight: 900; 
        text-align: left; 
    }
</style>

<div class="container-fluid">
    <div class="notification-container">
        @extends('Sidebar.notification')
    </div>

    <div class="information-container">
        <h1 class="mb-3 information">Admin Information</h1>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4" >
            <div class="card border-0 shadow-sm p-4 admin"style="padding: 0; margin:0;">
                <div class="text-center">
                    <img src="{{ asset('image/user.png') }}" alt="User Icon" class="img-fluid" style="width: 100px; height: 100px;"> <!-- Adjust the size as needed -->
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <i class="fas fa-edit" style="font-size: 1.2em; cursor: pointer; margin-right: 10px; font-weight:100;" title="Update Profile">Update Profile</i>
                </div>
                <p><strong>Username:</strong> {{ $admin->username }}</p>
                <p><strong>Contact No.:</strong> {{ $admin->Contact_no }}</p>
                <p><strong>Email Address:</strong> {{ $admin->email }}</p>     
            </div>
            <button class="btn btn-primary registerbutton mt-4 newadmin" onclick="toggleForm()">Register New Admin Account</button>
        </div>
    
        <div class="col-md-6 mb-4 register-form" style="display: none;">
            <div class="card border-0 shadow-sm p-4 register">
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
        
                <form action="{{ route('admin.update') }}" method="POST">
                    @csrf
        
                    <div class="form-group mb-4">
                        <label for="username" class="text-primary">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $admin->username) }}" placeholder="Enter Username" style="background-color: #f0f0f0;">
                    </div>
        
                    <div class="form-group mb-4">
                        <label for="contactNo" class="text-primary">Contact No.</label>
                        <input type="text" class="form-control" id="contactNo" name="contact_no" value="{{ old('Contact_no', $admin->Contact_no) }}" placeholder="Enter Contact Number" style="background-color: #f0f0f0;">
                    </div>
        
                    <div class="form-group mb-4">
                        <label for="email" class="text-primary">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $admin->email) }}" placeholder="Enter Email Address" style="background-color: #f0f0f0;">
                    </div>
        
                    <div class="form-group mb-4">
                        <label for="currentPassword" class="text-primary">Current Password</label>
                        <input type="password" class="form-control" id="currentPassword" name="currentPassword" placeholder="Enter Current Password" style="background-color: #f0f0f0;">
                    </div>
        
                    <div class="form-group mb-4">
                        <label for="newPassword" class="text-primary">New Password</label>
                        <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="Enter New Password" style="background-color: #f0f0f0;">
                    </div>
        
                    <div class="form-group mb-4">
                        <label for="newPassword_confirmation" class="text-primary">Re-type New Password</label>
                        <input type="password" class="form-control" id="newPassword_confirmation" name="newPassword_confirmation" placeholder="Re-type New Password" style="background-color: #f0f0f0;">
                    </div>
        
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary btn-sm me-2 w-25 save">Change</button>
                        <button type="reset" class="btn btn-outline-primary btn-sm w-25">Clear</button>
                    </div>
                </form>
            </div>
        </div>
        
        <script>
            function toggleForm() {
                var form = document.querySelector('.register-form');
                if (form.style.display === 'none' || form.style.display === '') {
                    form.style.display = 'block';
                } else {
                    form.style.display = 'none';
                }
            }
        </script>
    </div>
</div>

@endsection
