<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/Login/index.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <!-- Login Card -->
                <div class="card shadow">
                    <div class="card-body">

                        <!-- Logo + Breadcrumb -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <img src="../image/bustros.jpg" alt="Logo" class="logo">
                            
                            <!-- Breadcrumb Switch -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="#" id="customerBreadcrumb" class="role-switch active">Customer</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="#" id="adminBreadcrumb" class="role-switch">Admin</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="#" id="applicantsBreadcrumb" class="role-switch">Applicant</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('message'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                {{ session('message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Toasts -->
                        <div class="position-fixed bottom-0 end-0 p-3" id="toastContainer">
                            <!-- Toast Template -->
                            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <strong class="me-auto">Notification</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body" id="toastMessage"></div>
                            </div>
                        </div>

                        <!-- Customer Login Form -->
                        <form id="customerLogin" action="{{ route('login.authenticate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="customer">

                            <h3 class="text-center">CUSTOMER SIGN IN</h3>

                            <div class="mb-3">
                                <label for="customer_username" class="form-label">Username</label>
                                <input type="text" id="customer_username" name="username" class="form-control" placeholder="Enter your username" required>
                            </div>

                            <div class="mb-3">
                                <label for="customer_password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="customer_password" name="password" class="form-control" placeholder="Enter your password" required>
                                    <span class="input-group-text"><i class="fa fa-eye eye-icon" id="toggleCustomerPassword"></i></span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">LOG IN</button>
                        </form>

                        <!-- Admin Login Form -->
                        <form id="adminLogin" class="d-none" action="{{ route('login.authenticate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="admin">

                            <h3 class="text-center">ADMIN SIGN IN</h3>

                            <div class="mb-3">
                                <label for="admin_username" class="form-label">Username</label>
                                <input type="text" id="admin_username" name="username" class="form-control" placeholder="Enter your admin username" required>
                            </div>

                            <div class="mb-3">
                                <label for="admin_password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="admin_password" name="password" class="form-control" placeholder="Enter your admin password" required>
                                    <span class="input-group-text"><i class="fa fa-eye eye-icon" id="toggleAdminPassword"></i></span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">LOG IN</button>
                        </form>

                        <!-- Applicants Login Form -->
                        <form id="applicantsLogin" class="d-none" action="{{ route('applicants.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="role" value="applicant">

                            <h3 class="text-center">APPLICANT FORM</h3>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="applicant_firstname" class="form-label">First Name</label>
                                    <input type="text" id="applicant_firstname" name="firstname" class="form-control" placeholder="Enter first name" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="applicant_middlename" class="form-label">Middle Name</label>
                                    <input type="text" id="applicant_middlename" name="middlename" class="form-control" placeholder="Enter middle name">
                                </div>

                                <div class="col-md-4">
                                    <label for="applicant_lastname" class="form-label">Last Name</label>
                                    <input type="text" id="applicant_lastname" name="lastname" class="form-control" placeholder="Enter last name" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="applicant_age" class="form-label">Age</label>
                                    <input type="number" id="applicant_age" name="age" class="form-control" placeholder="Enter age" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="applicant_gender" class="form-label">Gender</label>
                                    <select id="applicant_gender" name="gender" class="form-select" required>
                                        <option value="" selected disabled>Select gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label for="applicant_address" class="form-label">Address</label>
                                    <input type="text" id="applicant_address" name="address" class="form-control" placeholder="Enter address" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="applicant_contact" class="form-label">Contact Number</label>
                                    <input type="tel" id="applicant_contact" name="contact" class="form-control" placeholder="Enter contact number" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="applicant_resume" class="form-label">Resume <small class="text-muted">(Max: 25MB)</small></label>
                                    <input type="file" id="applicant_resume" name="resume" class="form-control" required>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100">APPLY</button>
                                </div>
                            </div>
                        </form>

                        <!-- Additional Links (Only for Customers) -->
                        <div id="additionalLinks" class="text-center mt-3">
                            <!-- <a href="#" class="text-decoration-none">Forgot Password?</a>
                            <br> -->
                            <span>Don't have an account? <a href="{{ route('Login.Signup') }}" class="text-decoration-none"><strong>Sign Up</strong></a></span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../js/login/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script to trigger toast messages (success or error) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Check for session 'toast' message
            @if(session('toast'))
                const toastType = "{{ session('toast')['type'] }}";
                const toastMessage = "{{ session('toast')['message'] }}";

                // Set toast message
                document.getElementById('toastMessage').textContent = toastMessage;

                // Apply the appropriate class for success/error
                const toastElement = document.querySelector('.toast');
                if (toastType === 'success') {
                    toastElement.classList.add('bg-success', 'text-white');
                } else {
                    toastElement.classList.add('bg-danger', 'text-white');
                }

                // Show toast
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
            @endif
        });
    </script>
</body>
</html>
