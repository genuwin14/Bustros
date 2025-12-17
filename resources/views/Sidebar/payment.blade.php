@extends('Sidebar.sidebar')

@section('content')
<style>
    .container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
        color: #000;
    }
    .card {
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        padding: 20px;
        margin-bottom: 20px;
        color: #333;
    }

    .card h3 {
        margin: 0 0 10px 0;
        font-size: 1.5em;
        color: #007bff;
    }

    .card label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    .card input,
    .card select {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    .row {
        display: flex;
        gap: 20px; 
        margin-bottom: 15px; 
    }

    .form-group {
        flex: 1; 
    }

    .button-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn {
        margin-left: 10px;
    }
    .card input,
    .card select {
        width: 90%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px; 
        font-size: 14px;
        margin-left: 30px;
    }
    .card input{
        background-color: rgb(201, 199, 199);
    }
    .card label{
        margin-left:30px;
    }
    .member{
        font-size: 40px;
        color:gold;
        margin: 0;
        font-weight: 600;
    }
    .register{
        font-size: 50px;
        color:#020947; 
        margin: 0;
        margin-top: -20px;
        font-weight: bolder;    
    }

    /* Table styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 12px;
        text-align: center;
        border: 1px solid #ccc;
    }

    th {
        background-color: #f2f2f2;
    }

    .btn-action {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 5px 10px;
        cursor: pointer;
    }

    .btn-action:hover {
        background-color: #45a049;
    }
</style>

<div class="container-fluid">
    <div class="row align-items-center">
        <div class="col-auto">
            <img src="{{ asset('image/bustros.jpg') }}" alt="Sample Image" style="width: 100px; border-radius: 25%;">
        </div>
        <!-- <div class="col-auto">
            <p>Bustros</p>
        </div> -->
    </div>
    
    <p class="member">Point of Sale!</p>
    <p class="register">Add Payment</p>
    <div class="card">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('save-payment') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="form-group">
                    <label for="name">Name of Member:</label>
                    <select id="name" name="id" required>
                        <option value="">Select Member</option>
                        @foreach($users as $user)
                            @if($user->plan) 
                                <option value="{{ $user->id }}" data-plan="{{ $user->plan->plan }}" data-price="{{ $user->plan->price }}">
                                    {{ $user->username }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="plan">Plan:</label>
                    <select id="plan" name="plan" required>
                        <option value="">Select Plan</option>
                    </select>
                    @error('plan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group1" style="margin-right: 20px;">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" style="background-color:white;" required>
                    @error('price')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="date">Date of Join</label>
                    <input type="date" id="date" name="date_of_payment" required style="width: 400px; background-color:white;">
                    @error('date_of_payment')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="button-container">
                <button type="submit" class="btn btn-primary btn-sm" style="background-color:#020947; border: none;">Save</button>
                <button type="reset" class="btn btn-outline-primary btn-sm">Cancel</button>
            </div>
        </form>

        <script>
            document.getElementById('name').addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const plan = selectedOption.getAttribute('data-plan');
                const price = selectedOption.getAttribute('data-price');
                
                const planSelect = document.getElementById('plan');
                const priceInput = document.getElementById('price');

                // Reset the plan options
                planSelect.innerHTML = '<option value="">Select Plan</option>'; 

                if (plan) {
                    const option = document.createElement('option');
                    option.value = plan.trim();
                    option.textContent = plan.trim();
                    planSelect.appendChild(option);
                }

                // Set price input if available
                priceInput.value = price ? price : '';
            });
        </script>

    </div>

    <!-- Payment Plan Table -->
    <div class="card">
        <h3>Payment Plans</h3>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plans as $plan)
                    <tr>
                        <td>{{ $plan->firstname }} {{ $plan->lastname }}</td>
                        <td>{{ $plan->plan }}</td>
                        <td>
                            <span class="badge {{ $plan->status == 'paid' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($plan->status) }}
                            </span>
                        </td>
                        <td>
                            @if($plan->status == 'pending')
                                <form action="{{ route('update-payment-status', $plan->planid) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-action">Mark as Paid</button>
                                </form>
                            @else
                                <button class="btn btn-secondary" disabled>Paid</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
