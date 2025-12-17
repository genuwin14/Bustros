@extends('Sidebar.sidebar')

@section('content')
<div class="container-fluid">
    <div class="top-section">
        <div class="calendar-inventory-container">
            <div class="calendar-card">
                <div id="calendar"></div> <!-- FullCalendar container -->
            </div>
            <div class="inventory-card">
                <h3>Inventory</h3>
                <canvas id="inventoryChart"></canvas> <!-- Canvas for line graph -->
            </div>
        </div>
    </div>

    <!-- New row for admin-card and sales-card -->
    <!-- <div class="bottom-section">
        <div class="row w-100">
            <div class="col-12 col-md-6">
                <div class="admin-card card">
                    <h3>Admin Overview</h3>
                    <p>Some admin-related information</p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="sales-card card">
                    <h3>Sales Overview</h3>
                    <p>Some sales-related information</p>
                </div>
            </div>
        </div>
    </div> -->
</div>

<!-- Include FullCalendar CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>

<!-- Include Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Calendar initialization
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: [
                {
                    title: 'Meeting',
                    start: '2025-03-20T10:30:00',
                    end: '2025-03-20T12:30:00'
                },
                {
                    title: 'Conference',
                    start: '2025-03-25T14:00:00',
                    end: '2025-03-25T16:00:00'
                }
            ]
        });
        calendar.render();
    });

    // Inventory chart initialization
    var ctx = document.getElementById('inventoryChart').getContext('2d');
    var inventoryChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April', 'May', 'June'], // Example months
            datasets: [{
                label: 'Inventory Stock',
                data: [50, 40, 70, 65, 80, 60], // Example stock data
                fill: false,
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<!-- Include Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
<link rel="stylesheet" href="../css/Sidebar/dashboard.css">
@endsection
