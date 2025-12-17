<?php

namespace App\Http\Controllers;

use App\Models\Technicians;
use App\Models\Status;
use App\Models\User; // Import User model
use Illuminate\Http\Request;

class Home extends Controller
{
    public function home(Request $request)
    {
        if (!$request->session()->has('id')) {
            // Redirect to login if the user is not logged in
            return redirect()->route('Login.indexs')->withErrors('You must log in to access the home page.');
        }

        // Fetch all technicians with their status
        $technicians = Technicians::with('status')->get();

        // Get the logged-in user from the session
        $userId = $request->session()->get('id');

        // Retrieve the user along with their plan details
        $user = User::with('plan')->find($userId);

        // Pass the technicians, user data, and plan to the view
        return view('Home.index', compact('technicians', 'user'));
    }
}
