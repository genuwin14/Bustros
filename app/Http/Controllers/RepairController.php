<?php

namespace App\Http\Controllers;

use App\Models\Repairs;
use App\Models\User; // Add User model
use Carbon\Carbon;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function store(Request $request)
    {
        // Get the currently logged-in user based on session data
        $userId = session('id'); 

        if (!$userId) {
            return redirect()->back()->with('error', 'User not found');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        // Get today's date using Carbon
        $today = Carbon::today()->toDateString();

        // Check if the user has already submitted a request today
        $existingRequest = Repairs::where('id', $user->id)
            ->where('request_date', $today)
            ->first();

        if ($existingRequest) {
            // Redirect back with a session message if a request has already been made today
            return redirect()->back()->with('status', 'You have already submitted a request today.');
        }

        // Get the selected issue from the form
        $selectedIssue = $request->input('issue'); 

        // Create the new repair request with request_date set to today's date
        Repairs::create([
            'id' => $user->id,
            'repair_status' => 'request', // Set status to 'request' as per your requirements
            'problem' => $selectedIssue, // Store the selected issue in the database
            'request_date' => $today,
        ]);

        // Redirect back with a success message
        return redirect()->route('home')->with('status', 'Repair request submitted successfully!');
    }

}
