<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class Sidebar extends Controller
{
    public function sidebar()
    {
        // Retrieve the admin data using the adminid stored in the session
        $admin = Admin::find(session('adminid'));

        // Check if the admin exists in the database
        if (!$admin) {
            // If no admin found, redirect to the login page or handle the case as needed
            return redirect()->route('Login.indexs')->withErrors(['error' => 'Admin not found. Please log in again.']);
        }

        // Pass the admin data to the sidebar view
        return view('Sidebar.sidebar', ['admin' => $admin]);
    }
}

