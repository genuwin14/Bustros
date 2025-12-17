<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Controller
{
    public function dashboard()
    {
        // Get the logged-in admin's ID from the session
        $loggedInAdminId = session('adminid');
        
        // Fetch all admins except the logged-in one
        $admins = Admin::where('adminid', '!=', $loggedInAdminId)->get();
        
        // Pass the list of admins to the view
        return view('Sidebar.dashboard', compact('admins'));
    }
}
