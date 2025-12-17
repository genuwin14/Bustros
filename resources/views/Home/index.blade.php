<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bustros</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/Home/index.css">
    <link rel="stylesheet" href="../css/Home/schedule.css">

</head>
<body>
    @include('navbar.navbar')

    <section id="bustros" style="margin:0; padding: 0; border: none;">
        <div class="hero-section">
            <div class="hero-content">
                <h1>Welcome to the Buhi Satellite TV-RO System Customer</h1>
                <h1>and Employee Management System @if($user)
                    {{ $user->username }}!!!
                @else
                    <p>You are not logged in.</p>
                @endif</h1>
                <br>
                <h1 style="color: #cbf935">Start a better Internet!</h1>
                <h1 style="color: #cbf935">Come Join Us!</h1>
                {{-- <button style="border-radius: 10px;">Learn More</button> --}}
            </div>
        </div>

        <!-- Moved icons to the top right corner of the Bustros section -->
        <div class="icon-group d-flex align-items-center mt-3 position-absolute top-0 end-0 p-5">
            <!-- Profile Dropdown (without down arrow icon) -->
            <div class="dropdown mt-3">
                <!-- Profile Icon -->
                <i class="bi bi-person-circle icon" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                
                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li>
                        <a class="dropdown-item" href="#">
                            <strong>Name:</strong> 
                            <span>{{ $user->username }} </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <strong>Name:</strong> 
                            <span>{{ $user->email }} </span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <strong>Mobile No.:</strong> 
                            <span>{{ $user->cp_no }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <strong>Address:</strong> 
                            <span>{{ $user->address }}</span>
                        </a>
                    </li>
                    <!-- <li><hr class="dropdown-divider"></li> -->
                </ul>
            </div>
            <i class="bi bi-bell icon"></i>
            <i class="bi bi-heart icon"></i>
        </div>
    </section>

    <section id="about" class="text-light p-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <!-- Center: Heading -->
                <h1 class="about-title text-center flex-grow-1">About Us</h1>
            </div>

            <!-- Content -->
            <h2 class="offer-title">What we offer:</h2>

            <div class="row justify-content-center p-4">
                <div class="col-md-3">
                    <div class="offer-card">
                        <div class="card-content p-5">
                            <h5 class="text-primary fw-bold">Home</h5>
                            <h5 class="text-primary fw-bold">Internet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="offer-card ms-5">
                        <div class="card-content">
                            <h5 class="text-primary fw-bold">Cable</h5>
                            <h5 class="text-primary fw-bold">Tv</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mission and Vision -->
            <div class="row justify-content-center">
                <div class="col-md-5 mb-3">
                    <div class="mission-box p-4 bg-white text-dark text-center">
                        <h5 class="fw-bold">MISSION</h5>
                        <!-- Add mission content here -->
                    </div>
                </div>
                <div class="col-md-5 mb-3">
                    <div class="vision-box p-4 bg-white  text-dark text-center">
                        <h5 class="fw-bold">VISION</h5>
                        <!-- Add vision content here -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="plan" class="bg-light py-5 colored-bg">
        <div class="container">
            <!-- Flexbox row for icons and heading -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h1 class="text-right text-white" style="font-size: 30px; color: #504e4e;">JOIN OUR MEMBERSHIP</h1>
            </div> 
            <h1 class="mb-5 text-left" style="font-size: 30px; margin-left: 70px; color: #fff;">OUR PLAN</h1>

            <div class="row justify-content-center align-items-stretch" style="gap: 30px;">
                <!-- Plan Cards -->
                <div class="col-lg-auto col-md-auto mb-4" style="width: 200px; padding: 0 15px;">
                    <div class="plan-box plan-dark d-flex flex-column justify-content-between" style="height: 100%; width: 100%; padding: 20px;">
                        <h2 style="margin-top: 25px; font-size: 30px;">2599</h2>
                        <h2 style="font-size: 25px; margin: 0;">1 MONTH</h2>
                        <h2 style="font-size: 25px; margin: 0;">100MBPS</h2>
                    </div>
                </div>
                <div class="col-lg-auto col-md-auto mb-4" style="width: 200px; padding: 0 15px;">
                    <div class="plan-box plan-light d-flex flex-column justify-content-between" style="height: 100%; width: 100%; padding: 20px;">
                        <h2 style="margin-top: 30px; font-size: 30px;">1599</h2>
                        <h2 style="font-size: 25px; margin: 0;">1 MONTH</h2>
                        <h2 style="font-size: 25px; margin: 0;">50MBPS</h2>
                    </div>
                </div>
                <div class="col-lg-auto col-md-auto mb-4" style="width: 200px; padding: 0 15px;">
                    <div class="plan-box plan-medium d-flex flex-column justify-content-between" style="height: 100%; width: 100%; padding: 20px;">
                        <h2 style="margin-top: 30px; font-size: 30px;">300</h2>
                        <h2 style="font-size: 25px; margin: 0;">1 MONTH</h2>
                        <h2 style="font-size: 25px; margin: 0;">Cable TV</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="register" class="bg-light" style="display: flex; justify-content: center; align-items: center;">
        <div class="container-custom">
            @if($user)
                @php
                    // Get the latest plan based on 'planid' descending order
                    $latestPlan = $user->plan()->orderBy('planid', 'desc')->first();
                    
                    if ($latestPlan) {
                        $isExpired = now()->greaterThan($latestPlan->date_expiration);
                        $status = $isExpired ? 'EXPIRED' : strtoupper($latestPlan->status);
                        $statusColor = $isExpired ? 'gray' : ($latestPlan->status === 'paid' ? 'green' : 'red');
                    }
                @endphp

                @if($latestPlan)
                    <p>{{ $latestPlan->id }}</p> <!-- Display the Plan ID here -->

                    @if($isExpired)
                        <!-- Show membership form again for renewal -->
                        @include('membership.membership_form')
                    @else
                        <!-- Pass status and color directly to the display_plan view -->
                        @include('membership.display_plan', ['status' => $status, 'statusColor' => $statusColor])
                    @endif
                @else
                    @include('membership.membership_form')
                @endif
            @else
                @include('membership.membership_form')
            @endif
        </div>
    </section>

    @if(isset($status) && $status === 'PAID')
        <section id="schedule" style="color: #fff; margin: 0px; padding: 20px; border: none; background: linear-gradient(to top, #8E8E8E 0%, #4A4976 50%, #191970 100%);">
            <h1>DISPATCH SCHEDULE</h1>

            @if(session('status'))
                <div class="alert alert-info">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Main container holding everything -->
            <div class="dispatch-container text-dark">
                <!-- Request Repair form container -->
                <div class="request-container">
                    <h2>Request Repair</h2>
                    <form action="{{ route('repair.store') }}" method="POST" class="repair-form">
                        @csrf

                        <div class="form-group">
                            <label for="issue">Select Issue:</label>
                            <select name="issue" id="issue" required>
                                <option value="damaged_wire">Damaged Wire</option>
                                <option value="connection_issue">Connection Issue</option>
                                <option value="hardware_failure">Hardware Failure</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn request-repair-btn">REQUEST REPAIR</button>
                        </div>
                    </form>
                </div>

                <!-- User's Repair Requests container -->
                <div class="request-container mt-3">
                    <h2>Your Repair Requests</h2>

                    @if(isset($user) && $user->repairs->isNotEmpty())
                        @foreach($user->repairs as $repair)
                            <div class="repair-card">
                                <p><strong>Issue:</strong> {{ ucfirst(str_replace('_', ' ', $repair->problem)) }}</p>
                                <p><strong>Status:</strong> {{ ucfirst($repair->repair_status) }}</p>
                                <p><strong>Request Date:</strong> {{ $repair->request_date }}</p>
                            </div>
                        @endforeach
                    @else
                        <p>No repair requests found.</p>
                    @endif
                </div>
            </div>
        </section>
    @endif
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <!-- Bootstrap JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

    <script>
        document.querySelectorAll('.navbar a').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault(); 

                const targetSection = document.querySelector(this.getAttribute('href'));

                targetSection.scrollIntoView({
                    behavior: 'smooth', 
                    block: 'start' 
                });
            });
        });
    </script>
</body>
</html>
