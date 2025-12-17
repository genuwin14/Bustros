@extends('Sidebar.sidebar')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        h1 {
            margin-bottom: 20px;
        }
        .technician-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start; /* Align items to the left */
            gap: 20px;
        }
        .technician-card {
            width: 200px; /* Fixed width */
            height: 300px; /* Fixed height */
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            text-align: center;
            display: flex;
            flex-direction: column; /* Stack content vertically */
            justify-content: space-between; /* Space out elements evenly */
        }
        .technician-card img {
            width: 100%;
            height: 130px; /* Fixed height for images */
            object-fit: cover;
            border-bottom: 1px solid #ddd; /* Optional visual separation */
        }
        .technician-info {
            padding: 10px 0;
            font-weight: bold;
            background: linear-gradient(to bottom, #ff7f50, #ff4500);
            color: white;
            border-radius: 5px;
            margin: 10px 15px 5px;
            margin-top: 44px  !important;
        }
        .technician-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 10px 15px;
            margin-bottom: 50px;
        }
        .technician-buttons button {
            padding: 10px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            background: linear-gradient(to bottom, #ff7f50, #ff4500);
            color: white;
            cursor: pointer;
        }
        .technician-buttons button:hover {
            background: linear-gradient(to bottom, #ff6347, #e63900);
        }
        .add-technician {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 200px;
            height: 300px; /* Match the height of other cards */
            border: 2px dashed #aaa;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #666;
            cursor: pointer;
        }
        .add-technician:hover {
            border-color: #ff4500;
            color: #ff4500;
        }
        .form-group label {
            text-align: left;
            display: block; /* Ensures the label takes up full width */
        }

        .action-btns button {
            margin-right: 5px;
        }

        .technician-infos {
            align-items: left;
            justify-content: left;
            text-align: left;
            padding: 10px;
            margin: 10px;
            font-size: 12px;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(to bottom, #ff7f50, #ff4500);
        }
    </style>

    <div class="container-fluid">
    <h1>MANAGE TECHNICIANS</h1>
        <div class="technician-grid">
            @foreach($technicians as $technician)
                <div class="technician-card">
                    <!-- Display Technician's Image -->
                    <div class="technician-name" style="font-size: 1.5em; font-weight: 15px; margin-top: 20px;">
                        {{ $technician->fname }} {{ $technician->lname }}
                    </div>
                    <div class="technician-info"> Technician No.{{ $technician->techid }}</div>
                    <div class="technician-buttons">
                        <!-- Trigger modal unique to this technician -->
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#assignModal{{ $technician->techid }}">
                            ASSIGN
                        </button>
                        <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#finishModal{{ $technician->techid }}">
                            FINISH
                        </button>
                    </div>
                </div>   

                <!-- Modal to assign technician -->
                <div class="modal fade" id="assignModal{{ $technician->techid }}" tabindex="-1" aria-labelledby="assignModalLabel{{ $technician->techid }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="assignModalLabel{{ $technician->techid }}">Assign Technician No.{{ $technician->techid }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                @if ($technician->status->status === 'Working')
                                    @php
                                        // Fetch the ongoing task for the technician
                                        $ongoingTask = App\Models\Assign::where('techid', $technician->techid)
                                                                        ->whereHas('repair', function($query) {
                                                                            $query->where('repair_status', 'ongoing');
                                                                        })
                                                                        ->first();
                
                                        $user = $ongoingTask ? $ongoingTask->user : null;
                                        $username = $user ? $user->username : 'Unknown';
                                    @endphp
                                    <div class="alert alert-warning">
                                        This technician is currently working on another task for user "{{ $username }}" and cannot be assigned.
                                    </div>
                                @else
                                    <form action="{{ route('assign.technician') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="techid" value="{{ $technician->techid }}">
                
                                        <div class="form-group">
                                            <label for="repair" class="form-label">Select Repair to Assign</label>
                                            <select id="repair" name="repairid" class="form-control" required>
                                                <option value="">Select Repair</option>
                                                @foreach($technician->pending_repairs as $repair)
                                                    <option value="{{ $repair->repairid }}">
                                                        {{ $repair->user->username }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3">Assign Technician</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="finishModal{{ $technician->techid }}" tabindex="-1" aria-labelledby="finishModalLabel{{ $technician->techid }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="finishModalLabel{{ $technician->techid }}">Finish Repairs for Technician No.{{ $technician->techid }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('finish.repair') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="techid" value="{{ $technician->techid }}">
                                    <div class="form-group">
                                        <label for="repair" class="form-label">Select Ongoing Repair to Finish</label>
                                        <select id="repair" name="repairid" class="form-control" required>
                                            <option value="">Select Ongoing Repair</option>
                                            @foreach($technician->ongoing_repairs as $repair)
                                                <option value="{{ $repair->repairid }}">
                                                    {{ $repair->user->username }} 
                                                    {{-- - Repair ID: {{ $repair->repairid }} --}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-3">Finish Repair</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
            @endforeach

            <div class="add-technician">
                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#technicianModal">
                    <span>+</span>
                    <span>ADD TECHNICIAN</span>
                </button>
            </div>
        </div>
        
        <!-- Technician Card Grid -->
        <h2 class="mt-4">Repair Requests Validation</h2>
        <div class="technician-grid">
            @foreach($repairRequests as $request)
                <div class="technician-card" style>
                    <!-- Display User's Name -->
                    <div class="technician-name" style="font-size: 1.5em; font-weight: bold; margin-top: 20px;">
                        @if($request->user)
                            {{ $request->user->username }}
                        @else
                            No Technician Assigned
                        @endif
                    </div>

                    @if($request->user)
                        <div class="technician-infos">
                            <strong>Email:</strong> {{ $request->user->email }} <br>
                            <strong>Contact No.:</strong> {{ $request->user->cp_no }} <br>
                            <strong>Address:</strong> {{ $request->user->address }} <br>
                            <strong>Status:</strong> {{ $request->repair_status }}
                        </div>
                    @else
                        <div class="technician-info">
                            No user details available
                        </div>
                    @endif

                    <div class="technician-buttons">
                        @if($request->repair_status === 'request')
                            <form action="{{ route('repair.approve', $request->repairid) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success mt-3" style="width: 100%;">Approve</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    </div>
    
    <!-- Modal Structure -->
    <!-- <div class="modal fade" id="technicianModal" tabindex="-1" aria-labelledby="technicianModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center w-100" id="technicianModalLabel">Add New Technician</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('technician.store') }}" method="POST" class="text-center">
                        @csrf
                        <div class="form-group">
                            <label for="fname">First Name</label>
                            <input type="text" class="form-control" id="fname" name="fname" required>
                        </div>
                        <div class="form-group">
                            <label for="mname">Middle Name</label>
                            <input type="text" class="form-control" id="mname" name="mname">
                        </div>
                        <div class="form-group">
                            <label for="lname">Last Name</label>
                            <input type="text" class="form-control" id="lname" name="lname" required>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Add Technician</button>
                            <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal Structure -->
    <div class="modal fade" id="technicianModal" tabindex="-1" aria-labelledby="technicianModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> <!-- Centered and dynamically sized modal -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center w-100" id="technicianModalLabel">Add New Technician</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('technician.store') }}" method="POST" class="text-center">
                        @csrf
                        <div class="form-group">
                            <label for="applicant">Select Applicant</label>
                            <select class="form-control" id="applicant" name="applicant" required>
                                <option value="" selected disabled>Select an Applicant</option>
                                @foreach ($applicants as $applicant)
                                    <option value="{{ $applicant->id }}" 
                                            data-firstname="{{ $applicant->firstname }}" 
                                            data-middlename="{{ $applicant->middlename }}" 
                                            data-lastname="{{ $applicant->lastname }}">
                                        {{ $applicant->firstname }} {{ $applicant->middlename }} {{ $applicant->lastname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hidden input fields to store extracted names -->
                        <input type="hidden" id="fname" name="fname">
                        <input type="hidden" id="mname" name="mname">
                        <input type="hidden" id="lname" name="lname">

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Add Technician</button>
                            <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("applicant").addEventListener("change", function () {
            let selectedOption = this.options[this.selectedIndex];

            document.getElementById("fname").value = selectedOption.getAttribute("data-firstname");
            document.getElementById("mname").value = selectedOption.getAttribute("data-middlename") || "";
            document.getElementById("lname").value = selectedOption.getAttribute("data-lastname");
        });
    </script>
    
@endsection
