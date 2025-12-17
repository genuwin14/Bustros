<div style="display: flex; width: 100%; height: 70vh; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5); border-radius: 20px;">
    <!-- Left Section: User Details -->
    <div style="border-top-left-radius: 20px; border-bottom-left-radius: 20px; width: 50%; background-color: #ffffff; padding: 50px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <!-- Profile Circle -->
        <div style="width: 120px; height: 120px; background-color: #2c2c6c; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 28px; font-weight: bold; margin-bottom: 20px;">
            {{ strtoupper(substr(session('firstname'), 0, 1)) }}{{ strtoupper(substr(session('lastname'), 0, 1)) }}
        </div>

        <!-- User Information -->
        <div style="width: 80%;">
            <p><strong>Name:</strong> 
                <span style="background-color: #2c2c6c; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                    {{ session('firstname') }} {{ session('lastname') }}
                </span>
            </p>

            <p><strong>Mobile No.:</strong> 
                <span style="background-color: #2c2c6c; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                    {{ session('mobile_number') }}
                </span>
            </p>

            <p><strong>Email:</strong> 
                <span style="background-color: #2c2c6c; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                    {{ session('email') }}
                </span>
            </p>

            <p><strong>Plan:</strong> 
                <span style="background-color: #2c2c6c; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                    ₱{{ session('plan') }}
                </span>
            </p>

            <p><strong>Payment Method:</strong> 
                <span style="background-color: #2c2c6c; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                    {{ session('payment_method') }}
                </span>
            </p>

            <p><strong>Status:</strong> 
                <span style="background-color: {{ $statusColor }}; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                    {{ $status === 'PENDING' ? 'Pending' : ($status === 'PAID' ? 'Paid' : 'Expired') }}
                </span>
            </p>
        </div>
    </div>

    <!-- Right Section: Plan Confirmation -->
    <div style="border-top-right-radius: 20px; border-bottom-right-radius: 20px; width: 50%; background-color: #2c2c6c; color: white; padding: 50px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
        @if($status === 'PAID')
            <h3 style="text-align: center; font-size: 22px; font-weight: bold; margin-bottom: 20px;">
                CONGRATULATIONS, YOU SUCCESSFULLY AVAILED THE PLAN
            </h3>

            <div style="background-color: #6a5acd; padding: 15px; width: 80%; text-align: center; border-radius: 8px; margin-bottom: 15px;">
                <p><strong>Date Availed:</strong> {{ \Carbon\Carbon::parse(session('dateofplan'))->format('F d, Y') }}</p>
                <p><strong>Date Expiration:</strong> 
                    <span style="background-color: #2c2c6c; color: white; padding: 8px 12px; border-radius: 5px; display: block; text-align: center;">
                        {{ \Carbon\Carbon::parse(session('date_expiration'))->format('F d, Y') }}
                    </span>
                </p>
                <p><strong>Existing Plan:</strong> ₱{{ session('plan') }}</p>
            </div>

            <div style="background-color: #6a5acd; padding: 15px; width: 80%; text-align: center; border-radius: 8px;">
                <p><strong>Your plan is active.</strong></p>
                <p>Please renew your plan before the expiration date to avoid service interruption.</p>
            </div>

        @elseif($status === 'EXPIRED')
            <div style="background-color: #6a5acd; padding: 15px; width: 80%; text-align: center; border-radius: 8px; margin-bottom: 15px;">
                <p>Your plan has expired. Please renew to continue enjoying the services.</p>
            </div>

        @else
            <div style="background-color: #6a5acd; padding: 15px; width: 80%; text-align: center; border-radius: 8px; margin-bottom: 15px;">
                <p>YOU SUCCESSFULLY REGISTERED YOUR APPLICATION TO THE BUSTROS</p>
                <p>Wait for your validation update.</p>
            </div>

            <div style="background-color: #6a5acd; padding: 15px; width: 80%; text-align: center; border-radius: 8px;">
                <p>YOUR APPLICATION HAS BEEN APPROVED, PROCEED TO THE BUSTROS OFFICE TO SUBMIT YOUR REQUIREMENTS OR UPLOAD BELOW</p>
                <p><strong>PLEASE BRING THE FOLLOWING:</strong></p>
                <ul style="list-style-type: none; padding: 0; text-align: left;">
                    <li>1. Photocopy of Valid ID</li>
                    <li>2. Birth Certificate</li>
                </ul>
            </div>
        @endif
    </div>
</div>
