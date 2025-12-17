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
        margin-top: 80px;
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
    .card input,
    .card select {
        width: 90%;
        height: 50px;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px; 
        font-size: 14px;
        margin-left: 30px;
    }
    .card label{
        margin-left:30px;
        color: white;
    }
    .button-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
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
.show-entries-container {
    display: flex;
    align-items: center;
    justify-content: space-between; 
    padding: 10px; 
}

.left-container {
    display: flex;
    align-items: center;
}

.no-wrap {
    white-space: nowrap; 
    margin-right: 10px; 
    margin-top: -20px;
}

.small-dropdown {
    width: 60px !important; 
    padding: 5px; 
    font-size: 14px; 
    height: 40px !important;
}

.search-wrapper {
    display: flex; /* Aligns the input and icon horizontally */
    align-items: center; /* Vertically centers the icon with the input */
    justify-content: center; /* Centers both the input and icon in the container */
    margin-right: 30px;
}

.search-input {
    padding: 5px;
    font-size: 14px;
    width: 110px !important;
    height: 30px !important;
    padding-right: 30px; /* Adds space for the icon */
    box-sizing: border-box; /* Ensures padding does not affect width */
}

.search-icon {
    color: #999;
    pointer-events: none;
    font-size: 16px; /* Adjusts the size of the icon */
    margin-bottom: 10px;
    margin-left: 8px; /* Adds some space between the input and the icon */
}

.second-card {
    background-color: rgb(3, 0, 33);
    opacity: 0.7;
}

span {
    color: white;
}

.cardone {
    background-color: rgb(3, 0, 33);
}


</style>
<div class="container">
    <div class="notification-container">
        @extends('Sidebar.notification')
    </div>
    <div class="card cardone">
        <form action="{{ route('saveMembership') }}" method="POST">
            @csrf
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

            
            <div class="row">
                <div class="form-group">
                    <label for="plan">Plan Name:</label>
                    <select id="plan" name="plan" required>
                        <option value="" disabled selected>Select Plan</option>
                        <option value="bustros 1000">bustros 1000</option>
                        <option value="bustros 1500">bustros 1500</option>
                        <option value="bustros 2000">bustros 2000</option>
                        <option value="bustros 2500">bustros 2500</option>
                    </select>
                </div>
        
                <div class="form-group">
                    <label for="validity">Validity:</label>
                    <select id="validity" name="validity" required>
                        <option value="" disabled selected>Select Validity</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }} {{ $i === 1 ? 'month' : 'months' }}">
                                {{ $i }} {{ $i === 1 ? 'month' : 'months' }}
                            </option>
                        @endfor
                    </select>                    
                </div>
            </div>
        
            <div class="row">
                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <select id="email" name="email" required style="width: 480px;">
                        <option value="" disabled selected>Select Email</option>
                        @foreach($emails as $email)
                            <option value="{{ $email }}">{{ $email }}</option>
                        @endforeach
                    </select>
                </div>
            </div>   
        
            <div class="button-container">
                <button type="submit" class="btn btn-primary btn-sm" style="background-color:gold; border: none; margin-right: 10px; border-radius: 10px;">Save</button>
                <button type="reset" class="btn btn-outline-primary btn-sm" style="background-color: white; border-radius: 10px">Cancel</button>
            </div>
        </form>
        
    </div>

    <div class="card second-card">
        <div class="show-entries-container">
            <div class="left-container">
                <span class="no-wrap">Show Entries:</span>
                <select class="small-dropdown" id="entriesSelect">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="search-wrapper">
                <input type="text" class="search-input" placeholder="Search..." id="searchInput" />
                <i class="fas fa-search search-icon"></i>
            </div>
        </div>
    
        <div id="plansContainer" style="display: flex; align-items: flex-start; justify-content: space-between; padding: 10px; margin: 10px;">
            <!-- Rows will be rendered dynamically -->
        </div>
    </div>
    
    <script>
        // Example dataset
        const plans = [
            { name: "1 Month", validity: "1", amount: "800" },
            { name: "3 Month", validity: "3", amount: "2200" },
            { name: "6 Month", validity: "6", amount: "4300" },
            { name: "Annual", validity: "0", amount: "8500" },
        ];
    
        const plansContainer = document.getElementById("plansContainer");
        const searchInput = document.getElementById("searchInput");
    
        // Render plans dynamically
        function renderPlans(data) {
            plansContainer.innerHTML = `
                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                    <span><strong>Plan Name:</strong></span>
                    ${data
                        .map(
                            (plan) =>
                                `<span class="plan-name" style="margin-top: 5px;">${plan.name}</span>`
                        )
                        .join("")}
                </div>
                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                    <span><strong>Validity:</strong></span>
                    ${data
                        .map(
                            (plan) =>
                                `<span class="plan-validity" style="margin-top: 5px;">${plan.validity}</span>`
                        )
                        .join("")}
                </div>
                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                    <span><strong>Amount:</strong></span>
                    ${data
                        .map(
                            (plan) =>
                                `<span class="plan-amount" style="margin-top: 5px;">${plan.amount}</span>`
                        )
                        .join("")}
                </div>
                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                    <span><strong>Edit:</strong></span>
                    ${data
                        .map(
                            () =>
                                `<button style="margin-top: 5px; background: none; border: none; cursor: pointer;">
                                    <i class="fas fa-edit" style="color: #007BFF; font-size: 18px;"></i>
                                </button>`
                        )
                        .join("")}
                </div>
            `;
        }
    
        // Filter plans based on search input
        function filterPlans() {
            const searchValue = searchInput.value.toLowerCase();
            const filteredPlans = plans.filter((plan) => {
                return (
                    plan.name.toLowerCase().includes(searchValue) ||
                    plan.validity.toLowerCase().includes(searchValue) ||
                    plan.amount.toLowerCase().includes(searchValue)
                );
            });
            renderPlans(filteredPlans);
        }
    
        // Listen for search input changes
        searchInput.addEventListener("input", filterPlans);
    
        // Initial render
        renderPlans(plans);
    </script>
    
    
    
    

</div>
@endsection