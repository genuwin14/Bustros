<?php

namespace App\Http\Controllers;

use App\Models\Assign;
use App\Models\Repairs;
use App\Models\Technicians;
use App\Models\User;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AssignController extends Controller
{
    public function store(Request $request)
    {
        // Log the incoming request data for debugging
        Log::info('AssignController store method data:', $request->all());
    
        // Validate the incoming request
        $request->validate([
            'repairid' => 'required|exists:repair_request,repairid', 
            'techid' => 'required|exists:technician,techid', 
        ]);
    
        // Fetch the technician based on the provided ID
        $technician = Technicians::findOrFail($request->techid);
        $technicianStatus = Status::where('techid', $technician->techid)->firstOrFail();
    
        // Check if the technician's status is "Working"
        if ($technicianStatus->status === 'Working') {
            // Fetch the technician's ongoing task (filter only ongoing tasks)
            $ongoingTask = Assign::where('techid', $technician->techid)
                                 ->whereHas('repair', function($query) {
                                     $query->where('repair_status', 'ongoing');  
                                 })
                                 ->first();
            
            // If there is an ongoing task, fetch the user associated with it
            $user = $ongoingTask ? User::find($ongoingTask->id) : null;
    
            $username = $user ? $user->username : 'Unknown'; 
    
            return redirect()->back()->withErrors(['error' => "This technician is currently working on another task for user '$username' and cannot be assigned."]);
        }
    
        // Proceed with assignment if the technician is available
        $repair = Repairs::findOrFail($request->repairid); 
        $user = User::findOrFail($repair->id); 
    
        // Assign the technician to the repair request (store in the 'assign' table)
        Assign::create([
            'techid' => $technician->techid, 
            'id' => $repair->id,             
            'repairid' => $repair->repairid, 
        ]);
    
        // Update the repair request status from 'pending' to 'ongoing'
        $repair->update(['repair_status' => 'ongoing']); 
    
        // Update the technician's status to "Working"
        $technicianStatus->update([
            'status' => 'Working',           
            'designation' => $user->address, 
        ]);
    
        // Redirect or respond with a success message
        return redirect()->route('technician')->with('success', 'Technician assigned, and statuses updated!');
    }
    



}



