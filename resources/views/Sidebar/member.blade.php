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
        background-color: rgb(3, 0, 33);
        opacity: 0.7;
    }
    span{
        color: white;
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
        .date-expiration-overdue {
        color: red;
        font-weight: bold;
    }
</style>

<div class="container-fluid">
    <div class="notification-container">
        @extends('Sidebar.notification')
    </div>
    <h1>Active Members</h1>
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
                <input type="text" class="search-input" id="searchInput" placeholder="Search..." />
                <i class="fas fa-search search-icon"></i> 
            </div>
        </div>

        <div id="userList" style="display: flex; flex-direction: column; padding: 10px; margin: 10px;">
            <!-- Table Headers -->
            <div style="display: flex; justify-content: space-between; font-weight: bold;  padding: 5px 0;">
                <span style="flex: 1;">Name</span>
                <span style="flex: 1;">Member ID</span>
                <span style="flex: 1;">Date Expiration</span>
            </div>
            <!-- User Data Rows -->
            @foreach($users as $user)
            <div class="user-row" style="display: flex; justify-content: space-between; padding: 5px 0; ">
                <!-- Username -->
                <span style="flex: 1;" class="user-data" data-name="{{ $user->username }}" data-id="{{ $user->id }}" data-expiration="{{ optional($user->plan)->date_expiration }}">
                    {{ $user->username }}
                </span>
                
                <!-- Member ID -->
                <span style="flex: 1;" class="user-data" data-name="{{ $user->username }}" data-id="{{ $user->id }}" data-expiration="{{ optional($user->plan)->date_expiration }}">
                    {{ $user->id }}
                </span>

                <!-- Date Expiration -->
                @php
                    $dateExpiration = optional($user->plan)->date_expiration;
                    $lastPaymentDate = $user->payments->sortByDesc('date_of_payment')->first()?->date_of_payment;

                    $isOverdueWithoutPayment = $dateExpiration 
                        && \Carbon\Carbon::parse($dateExpiration)->isPast() 
                        && (!$lastPaymentDate || \Carbon\Carbon::parse($lastPaymentDate)->lt(\Carbon\Carbon::parse($dateExpiration)));
                @endphp
                <span style="flex: 1;" class="user-data {{ $isOverdueWithoutPayment ? 'date-expiration-overdue' : '' }}" data-name="{{ $user->username }}" data-id="{{ $user->id }}" data-expiration="{{ $dateExpiration }}">
                    {{ $dateExpiration ? \Carbon\Carbon::parse($dateExpiration)->format('M d, Y') : 'N/A' }}
                </span>



            </div>
            @endforeach
        </div>
        
        

        <div class="button-container">
            <button id="prevButton" class="btn btn-primary btn-sm" style="background-color:#020947; border: none; margin-right: 10px;" disabled>Previous</button>
            <button id="nextButton" class="btn btn-primary btn-sm" style="background-color:#020947; border: none;">Next</button>
        </div>
    </div>
</div>

<script>
    const entriesSelect = document.getElementById('entriesSelect');
    const userRows = document.querySelectorAll('.user-row');
    const prevButton = document.getElementById('prevButton');
    const nextButton = document.getElementById('nextButton');
    const searchInput = document.getElementById('searchInput');

    let currentPage = 1;
    let filteredRows = Array.from(userRows);

    const getMaxPages = () => Math.ceil(filteredRows.length / parseInt(entriesSelect.value, 10));

    function updateVisibleEntries() {
        const selectedValue = parseInt(entriesSelect.value, 10);
        const startIndex = (currentPage - 1) * selectedValue;
        const endIndex = startIndex + selectedValue;

        // Hide all rows first
        userRows.forEach(row => row.style.display = 'none');

        // Display only the filtered rows within the current page range
        filteredRows.slice(startIndex, endIndex).forEach(row => {
            row.style.display = 'flex';
        });

        // Update button states
        prevButton.disabled = currentPage === 1;
        nextButton.disabled = currentPage === getMaxPages();
    }

    function handlePagination(direction) {
        const maxPages = getMaxPages();

        if (direction === 'next' && currentPage < maxPages) {
            currentPage++;
        } else if (direction === 'prev' && currentPage > 1) {
            currentPage--;
        }

        updateVisibleEntries();
    }

    // Event Listeners
    entriesSelect.addEventListener('change', () => {
        currentPage = 1; // Reset to first page when changing the entries per page
        updateVisibleEntries();
    });

    prevButton.addEventListener('click', () => handlePagination('prev'));
    nextButton.addEventListener('click', () => handlePagination('next'));

    // Search Logic
    searchInput.addEventListener('input', function () {
        const filter = this.value.toLowerCase();

        // Filter the rows based on search input
        filteredRows = Array.from(userRows).filter(row => {
            const name = row.querySelector('.user-data[data-name]').getAttribute('data-name').toLowerCase();
            const id = row.querySelector('.user-data[data-id]').getAttribute('data-id').toLowerCase();
            const expiration = row.querySelector('.user-data[data-expiration]').getAttribute('data-expiration').toLowerCase();

            return name.includes(filter) || id.includes(filter) || expiration.includes(filter);
        });

        currentPage = 1; // Reset to first page on search
        updateVisibleEntries();
    });

    // Initialize on Page Load
    updateVisibleEntries();
</script>

@endsection