@extends('Sidebar.sidebar')

@section('content')
<style>
    .container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
        margin-left: 270px; 
        color: #000;
    }

    .card {
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 1100px; 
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
        background-color:white;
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
    }
    .feedback{
        margin-right:20px;
        font-size: 20px;
        color: #020947;
        font-weight: 300;
    } */

</style>

<div class="container">
    <div class="notification-container">
        {{-- <span class="feedback">Feedback</span> 
        <i class="fas fa-bell notification-icon"></i> --}}
        @extends('Sidebar.notification')
    </div>
    <p class="member">Become a Member!</p>
    <p class="register">Register</p>
    <div class="card">
        <form action="{{ route('members.store') }}" method="POST">
            @csrf
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Display validation errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <div class="row">
                <div class="form-group col-md-6 mb-3">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="form-group col-md-6 mb-3">
                    <label for="date_joined">Date Joined:</label>
                    <input type="date" id="date_joined" name="date_joined" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6 mb-3">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="form-group col-md-6 mb-3">
                    <label for="contact_no">Contact No:</label>
                    <input type="text" id="contact_no" name="contact_no" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6 mb-3">
                    <label for="plan">Plan:</label>
                    <input type="text" id="plan" name="plan" class="form-control" required>
                </div>

                <div class="form-group col-md-6 mb-3">
                    <label for="price">Price:</label>
                    <input type="text" id="price" name="price" class="form-control" required>
                </div>
            </div>

            <div class="button-container">
                <button type="submit" class="btn btn-primary btn-sm" style="background-color:#020947; border: none;">Apply Membership</button>
                <button type="reset" class="btn btn-outline-primary btn-sm">Cancel</button>
            </div>
        </form>
    </div>
</div>

@endsection
