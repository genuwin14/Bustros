<!DOCTYPE html>
<html lang="en">
<hea,likvd>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/Login/signup.css">
    
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <div class="card shadow p-4" style="max-width: 600px; width: 100%; position: relative;">
        <!-- Bustros Logo -->
        <div class="position-absolute" style="top: 10px; left: 15px;">
            <img src="../image/bustros.jpg" alt="Bustros Logo" style="width: 50px; height: auto; border-radius: 10px;">
        </div>

        <h2 class="text-center mt-4 mb-4">Bustros Sign Up</h2>

        <form method="POST" action="{{ route('user.store') }}" id="signupForm" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    <div class="text-danger small d-none" id="email_error">Email must end with @gmail.com.</div>
                </div>

                <div class="col-md-6">
                    <label for="cp_no" class="form-label">Cellphone Number</label>
                    <input type="text" class="form-control" id="cp_no" name="cp_no" placeholder="Enter your cellphone number" required>
                    <div class="text-danger small d-none" id="cp_no_error">Must be exactly 11 digits.</div>
                </div>

                <div class="col-md-6">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="Enter your address" required>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        <span class="input-group-text"><i class="fas fa-eye eye-icon" id="togglePassword"></i></span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="reenterpassword" class="form-label">Re-enter Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="reenterpassword" name="password_confirmation" placeholder="Re-enter your password" required>
                        <span class="input-group-text"><i class="fas fa-eye eye-icon" id="toggleReenterPassword"></i></span>
                    </div>
                    <div class="text-danger small d-none" id="password_error">Passwords do not match.</div>
                </div>

                <div class="col-md-6">
                    <label for="front_id" class="form-label">Valid ID (Front) <small class="text-muted">(Max: 25MB)</small></label>
                    <input type="file" class="form-control" id="front_id" name="front_id" accept="image/*" required>
                    <div class="text-danger small d-none" id="front_id_error">File size must be 25MB or less.</div>
                </div>

                <div class="col-md-6">
                    <label for="back_id" class="form-label">Valid ID (Back) <small class="text-muted">(Max: 25MB)</small></label>
                    <input type="file" class="form-control" id="back_id" name="back_id" accept="image/*" required>
                    <div class="text-danger small d-none" id="back_id_error">File size must be 25MB or less.</div>
                </div>

            </div>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                <label class="form-check-label" for="terms">Accept all terms and conditions</label>
                <div class="text-danger small d-none" id="terms_error">You must accept the terms and conditions.</div>
            </div>

            <button type="button" class="btn btn-primary w-100 mt-3" id="registerBtn">Register</button>

            <div class="text-center mt-3">
                <a href="{{ route('Login.indexs') }}" class="text-decoration-none">Already have an account? <strong>Login here</strong></a>
            </div>

        </form>
    </div>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        document.getElementById('togglePassword').addEventListener('click', function () {
            togglePasswordVisibility('password', 'togglePassword');
        });

        document.getElementById('toggleReenterPassword').addEventListener('click', function () {
            togglePasswordVisibility('reenterpassword', 'toggleReenterPassword');
        });

        document.getElementById('registerBtn').addEventListener('click', function () {
            let isValid = true;

            const emailInput = document.getElementById('email');
            const emailError = document.getElementById('email_error');
            const cpNoInput = document.getElementById('cp_no');
            const cpNoError = document.getElementById('cp_no_error');
            const termsCheckbox = document.getElementById('terms');
            const termsError = document.getElementById('terms_error');
            const passwordInput = document.getElementById('password');
            const reenterPasswordInput = document.getElementById('reenterpassword');
            const passwordError = document.getElementById('password_error');
            const frontIdInput = document.getElementById('front_id');
            const frontIdError = document.getElementById('front_id_error');
            const backIdInput = document.getElementById('back_id');
            const backIdError = document.getElementById('back_id_error');

            // Validate email
            if (!emailInput.value.trim().endsWith('@gmail.com')) {
                emailError.classList.remove('d-none');
                isValid = false;
            } else {
                emailError.classList.add('d-none');
            }

            // Validate phone number
            if (cpNoInput.value.trim().length !== 11 || !/^\d+$/.test(cpNoInput.value.trim())) {
                cpNoError.classList.remove('d-none');
                isValid = false;
            } else {
                cpNoError.classList.add('d-none');
            }

            // Validate terms checkbox
            if (!termsCheckbox.checked) {
                termsError.classList.remove('d-none');
                isValid = false;
            } else {
                termsError.classList.add('d-none');
            }

            // Validate password match
            if (passwordInput.value !== reenterPasswordInput.value) {
                passwordError.classList.remove('d-none');
                isValid = false;
            } else {
                passwordError.classList.add('d-none');
            }

            // Validate file size (Max: 25MB)
            const validateFileSize = (fileInput, errorElement) => {
                if (fileInput.files.length > 0 && fileInput.files[0].size > 25 * 1024 * 1024) { // 25MB in bytes
                    errorElement.classList.remove('d-none');
                    isValid = false;
                } else {
                    errorElement.classList.add('d-none');
                }
            };

            validateFileSize(frontIdInput, frontIdError);
            validateFileSize(backIdInput, backIdError);

            // Submit form if valid
            if (isValid) {
                document.getElementById('signupForm').submit();
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
