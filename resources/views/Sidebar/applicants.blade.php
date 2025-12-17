@extends('Sidebar.sidebar')

@section('content')
<div class="container-fluid mt-4">
    <h1 class="text-left">Applicants Management</h1>

    <!-- Applicants Table -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5>Pending Applicants</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applicants as $index => $applicant)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $applicant->firstname }} {{ $applicant->middlename }} {{ $applicant->lastname }}</td>
                        <td>{{ $applicant->age }}</td>
                        <td>{{ $applicant->gender }}</td>
                        <td>{{ $applicant->address }}</td>
                        <td>{{ $applicant->contact }}</td>
                        <td>
                            <form action="{{ route('applicants.approve', $applicant->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form action="{{ route('applicants.deny', $applicant->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Deny</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No applicants</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Approved Applicants Table -->
    <div class="card mt-4">
        <div class="card-header bg-success text-white">
            <h5>Approved Applicants</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($approvedApplicants as $index => $applicant)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $applicant->firstname }} {{ $applicant->middlename }} {{ $applicant->lastname }}</td>
                        <td>{{ $applicant->age }}</td>
                        <td>{{ $applicant->gender }}</td>
                        <td>{{ $applicant->address }}</td>
                        <td>{{ $applicant->contact }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No approved applicants</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
