<?php

namespace App\Http\Controllers;

use App\Models\Technicians;
use App\Models\Applicant;
use App\Models\Repairs;
use App\Models\Assign;
use Illuminate\Http\Request;
use App\Models\Status;

class Technician extends Controller
{

    public function technician()
    {
        if (!session()->has('adminid')) {
            return redirect()->route('Login.indexs')->withErrors('You must log in to access this page.');
        }

        // Fetch all technicians
        $technicians = Technicians::all();

        // Fetch applicants with status = 1 (Approved)
        $applicants = Applicant::where('status', 1)->get();

        // Fetch all pending repairs
        $pending_repairs = Repairs::where('repair_status', 'pending')
                                ->with('user')
                                ->get();

        // Fetch all ongoing repairs
        $ongoing_repairs = Repairs::where('repair_status', 'ongoing')
                                ->with('user')
                                ->get();

        // Assign repairs to each technician
        foreach ($technicians as $technician) {
            $technician->pending_repairs = $pending_repairs;

            $technician->ongoing_repairs = $ongoing_repairs->filter(function ($repair) use ($technician) {
                return Assign::where('repairid', $repair->repairid)
                            ->where('techid', $technician->techid)
                            ->exists();
            });
        }

        // Fetch repair requests (pending approval or approved)
        $repairRequests = Repairs::whereIn('repair_status', ['request', 'approved_request'])->with('user')->get();

        return view('Sidebar.technician', [
            'technicians' => $technicians,
            'repairRequests' => $repairRequests,
            'applicants' => $applicants, // Pass approved applicants to the view
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'applicant' => 'required|exists:applicants,id',
        ]);

        // Fetch the applicant details
        $applicant = Applicant::findOrFail($request->applicant);

        // Check if the technician already exists
        $existingTechnician = Technicians::where('fname', $applicant->firstname)
                                        ->where('mname', $applicant->middlename)
                                        ->where('lname', $applicant->lastname)
                                        ->first();

        if ($existingTechnician) {
            return redirect()->route('technician')->with('error', 'Technician already exists!');
        }

        // Create new technician
        $technician = Technicians::create([
            'fname' => $applicant->firstname,
            'mname' => $applicant->middlename,
            'lname' => $applicant->lastname,
        ]);

        // Assign default status
        Status::create([
            'techid' => $technician->techid,
            'status' => 'Available',
        ]);

        return redirect()->route('technician')->with('success', 'Technician added successfully!');
    }

    // Approve Repair Request
    public function approveRepair($repairid)
    {
        $repair = Repairs::find($repairid);
        if ($repair) {
            // Change the status of the repair to 'approved_request'
            $repair->repair_status = 'pending';
            $repair->save();  // Save the changes without deleting the record
        }
        return redirect()->back()->with('success', 'Repair request approved.');
    }

    public function finishRepair(Request $request)
    {
        // Find the assigned repair based on the repairid and techid
        $assign = Assign::where('repairid', $request->repairid)
                        ->where('techid', $request->techid)
                        ->first();

        if ($assign) {
            // Update the repair status to 'complete'
            $repair = Repairs::find($request->repairid);

            if ($repair) {
                $repair->repair_status = 'complete'; 
                $repair->finish_request = now()->toDateString(); 
                $repair->save();

                // Update technician's status and clear the designation
                $technicianStatus = Status::where('techid', $request->techid)->first();

                if ($technicianStatus) {
                    $technicianStatus->update([
                        'status' => 'Available',  
                        'designation' => null,   
                    ]);
                }

                return redirect()->route('technician')->with('success', 'Repair completed, and technician designation cleared!');
            }
        }

        return redirect()->route('technician')->with('error', 'Repair not found or technician not assigned!');
    }

}
