<!-- Membership Form -->
<form action="{{ route('saveMembership') }}" method="POST">
    @csrf
    <div class="container-custom">
        <div class="form-container">
            <h4 class="text-center">BUSTROS INTERNET PLAN APPLICATION FORM</h4>
            @if(session('error'))
                <div class="alert alert-danger text-center">
                    {{ session('error') }}
                </div>
            @endif
            <div class="mb-2">NAME</div>
            <div class="name-container">
                <input type="text" name="lastname" class="form-control" placeholder="*LAST NAME" required>
                <input type="text" name="firstname" class="form-control" placeholder="*FIRST NAME" required>
            </div>
            <div class="mb-2 mt-3">MOBILE NUMBER</div>
            <input type="text" name="mobile_number" class="form-control" placeholder="**********" required>
            <div class="mb-2 mt-3">EMAIL ADDRESS</div>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" readonly required>
            <div class="mb-2 mt-3">HOME ADDRESS</div>
            <input type="text" name="address" class="form-control" required>
            <div class="mb-2 mt-3">SELECT PLAN</div>
            <select name="plan" class="form-control" required>
                <option value="" disabled selected>-- Select a Plan --</option>
                <option value="2599">₱2,599</option>
                <option value="1599">₱1,599</option>
                <option value="300">₱300</option>
            </select>
            <div class="mb-2 mt-3">PAYMENT METHOD</div>
            <div class="d-flex">
                <input type="radio" name="payment_method" value="GCASH" class="me-1" required> GCASH
                <input type="radio" name="payment_method" value="WALK-IN" class="ms-3 me-1" required> WALK IN
            </div>
            <button type="submit" class="btn btn-submit w-100 mt-3">SUBMIT</button>
        </div>
    </div>
</form>

<!-- Visit Your Office Section -->
<div class="office">
    <h4 style="color: #000; font-weight: bold;">Visit our office</h4>
    <div class="bg-dark-custom social">
        <p class="text-warning">Address:</p>
        <p class="text-warning">Facebook:</p>
        <p class="text-warning">Contact Number:</p>
        <h5 class="text-primary">Our socials</h5>
        <div class="d-flex">
            <a href="https://www.facebook.com/bustros.buhi" style="color: white; margin-right: 15px; text-decoration: none;">
                <i class="fab fa-facebook" style="font-size: 24px;"></i>
            </a>
            <a href="https://www.messenger.com" style="color: white; text-decoration: none;">
                <i class="fab fa-facebook-messenger" style="font-size: 24px;"></i>
            </a>
        </div>
    </div>
</div>