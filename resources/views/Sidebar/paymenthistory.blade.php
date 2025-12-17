@extends('Sidebar.sidebar')

@section('content')
<style>
    .card {
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        padding: 20px;
        margin-bottom: 20px;
        color: #333;
        margin-top: 30px;
    }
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
        margin-top: -0px;
    }

    .small-dropdown {
        width: 60px !important; 
        padding: 5px; 
        font-size: 14px; 
        height: 30px !important;
    }

    .search-input {
        padding: 5px;
        font-size: 14px;
        width: 200px; 
        height: 30px !important; 
    }
    .search-icon {
        margin-left: 10px; 
        font-size: 20px; 
        color: #999;
        cursor: pointer; 
    }
    .search-wrapper {
        display: flex;
        align-items: center; 
        margin-right: 30px; 
    }
    .second-card{
        background-color:white;
        opacity: 0.7;
    }
    span{
        color: black;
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
    .button-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }
    .form-group {
        display: flex;
        align-items: flex-start;
        gap: 40px;
    }
    .input-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    label {
        margin-bottom: 5px;
        font-weight: bold; 
    }
    .form-group {
        display: flex;
        align-items: flex-start;
        gap: 40px;
    }
    .input-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    label {
        margin-bottom: 5px;
        font-weight: bold;
    }
    .styled-input {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 150px;
        transition: border-color 0.3s, box-shadow 0.3s;
        background-color: grey;
    }
    .styled-input:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        outline: none;
    }
    .total {
        display: flex;
        align-items: center;
    }
    .total-value {
        padding: 10px; 


        margin-left: 5px; 
        width: 50px; 
        text-align: center; 
    }
    .no-wrap {
        white-space: nowrap;
    }
</style>

<div class="container-fluid">
    <div class="notification-container">
        {{-- <span class="feedback">Feedback</span> 
        <i class="fas fa-bell notification-icon"></i> --}}
        @extends('Sidebar.notification')
    </div>
    <h1>Sales Report</h1>
    <div class="card one-card">
        <form class="form-group" id="reportForm">
            <div class="input-group">
                <label for="start-date">From:</label>
                <input type="date" id="start-date" name="start-date" class="styled-input">
            </div>

            <div class="input-group">
                <label for="end-date">To:</label>
                <input type="date" id="end-date" name="end-date" class="styled-input">
            </div>

            <div class="input-group total no-wrap">
                <label>Total:</label>
                <span id="total" class="total-value">0.00</span>
            </div>
        </form>
    </div>

    <script>
        const startDateInput = document.getElementById('start-date');
        const endDateInput = document.getElementById('end-date');
        const totalDisplay = document.getElementById('total');

        function fetchTotal() {
            const startDate = startDateInput.value;
            const endDate = endDateInput.value;

            // Validate that both dates are selected
            if (!startDate || !endDate) {
                totalDisplay.textContent = '0.00';
                return;
            }

            // Make an AJAX request to fetch the total
            fetch('{{ route('payment.calculateTotal') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ start_date: startDate, end_date: endDate })
            })
                .then(response => response.json())
                .then(data => {
                    // Ensure total is a number before formatting
                    const total = Number(data.total) || 0;
                    totalDisplay.textContent = total.toFixed(2);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while calculating the total.');
                });
        }

        // Attach event listeners to date inputs
        startDateInput.addEventListener('change', fetchTotal);
        endDateInput.addEventListener('change', fetchTotal);
    </script>

    <div class="card second-card">
        <h1>Payment History</h1>
        <div class="show-entries-container">
            <div class="left-container">
                <span class="no-wrap">Show Entries:</span>
                <select class="small-dropdown" id="entriesDropdown">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="search-wrapper">
                <input type="text" class="search-input" id="searchInput" placeholder="Search..." />
                <i class="fas fa-search search-icon"></i>
            </div>
        </div>

        <!-- User List Section -->
        <div id="userList" style="display: flex; flex-direction: column; padding: 10px; margin: 10px;">
            <!-- Table Headers -->
            <div style="display: flex; justify-content: space-between; font-weight: bold; padding: 5px 0;">
                <span style="flex: 1;">Name</span>
                <span style="flex: 1;">Member ID</span>
                <span style="flex: 1;">Payment</span>
                <span style="flex: 1;">Date Paid</span>
                <span style="flex: 1;">Date Expiration</span>
            </div>

            <!-- Loop through payments -->
            @foreach($payments as $payment)
                <div class="user-row" style="display: flex; justify-content: space-between; padding: 5px 0;">
                    <span style="flex: 1;" class="user-data">
                        {{ $payment->user->username }}
                    </span>
                    <span style="flex: 1;" class="user-data">
                        {{ $payment->user->id }}
                    </span>
                    <span style="flex: 1;" class="user-data">
                        {{-- Display the payment price --}}
                        {{ number_format($payment->price, 2) }}
                    </span>
                    <span style="flex: 1;" class="user-data">
                        {{ \Carbon\Carbon::parse($payment->date_of_payment)->format('M d, Y') }}
                    </span>
                    <span style="flex: 1;" class="user-data">
                        {{ optional($payment->user->plan)->date_expiration ? \Carbon\Carbon::parse(optional($payment->user->plan)->date_expiration)->format('M d, Y') : 'N/A' }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="button-container">
            <button type="button" class="btn btn-primary btn-sm" style="background-color:#020947; border: none; margin-right: 10px;">Previous</button>
            <button type="button" class="btn btn-primary btn-sm" style="background-color:#020947; border: none;">Next</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const entriesDropdown = document.getElementById('entriesDropdown');
            const searchInput = document.getElementById('searchInput');
            const userList = document.getElementById('userList');
            const userRows = Array.from(userList.querySelectorAll('.user-row'));
            const prevButton = document.querySelector('.button-container button:first-child');
            const nextButton = document.querySelector('.button-container button:last-child');

            let currentPage = 1;
            let rowsPerPage = parseInt(entriesDropdown.value, 10);

            // Function to display rows for the current page
            const displayRows = () => {
                const searchText = searchInput.value.toLowerCase().trim();
                const filteredRows = userRows.filter(row => {
                    // Check if any cell in the row contains the search text
                    return Array.from(row.querySelectorAll('.user-data')).some(cell => 
                        cell.textContent.toLowerCase().includes(searchText)
                    );
                });
                const totalRows = filteredRows.length;

                const startIndex = (currentPage - 1) * rowsPerPage;
                const endIndex = Math.min(startIndex + rowsPerPage, totalRows);

                userRows.forEach(row => (row.style.display = 'none')); // Hide all rows
                filteredRows.forEach((row, index) => {
                    if (index >= startIndex && index < endIndex) {
                        row.style.display = 'flex';
                    }
                });

                // Enable or disable buttons based on the current page
                prevButton.disabled = currentPage === 1;
                nextButton.disabled = endIndex >= totalRows;
            };

            // Function to handle pagination button clicks
            const handlePagination = (direction) => {
                currentPage += direction;
                displayRows();
            };

            // Event listeners for pagination buttons
            prevButton.addEventListener('click', () => handlePagination(-1));
            nextButton.addEventListener('click', () => handlePagination(1));

            // Update rowsPerPage when dropdown value changes
            entriesDropdown.addEventListener('change', () => {
                rowsPerPage = parseInt(entriesDropdown.value, 10);
                currentPage = 1; // Reset to first page
                displayRows();
            });

            // Event listener for search input
            searchInput.addEventListener('input', () => {
                currentPage = 1; // Reset to first page on search
                displayRows();
            });

            // Initial display
            displayRows();
        });
    </script>

</div>

@endsection