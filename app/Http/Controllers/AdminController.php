<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AdminController extends Controller
{
    public function Admin()
    {   
        if (!session()->has('adminid')) {
            // Redirect to the login page if the admin is not logged in
            return redirect()->route('Login.indexs')->withErrors('You must log in to access this page.');
        }
        // Retrieve the admin data using the adminid from the session
        $admin = Admin::where('adminid', session('adminid'))->first();

        if (!$admin) {
            // Handle the case where the admin isn't found in the database
            return redirect()->route('login')->withErrors('Admin not found.');
        }

        // Pass the admin data to the view
        return view('Sidebar.admin', compact('admin'));
    }
    public function update(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'username' => 'required|string|max:255',
            'contact_no' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'currentPassword' => 'required|string|min:8', 
            'newPassword' => 'nullable|string|min:8|confirmed', 
        ]);

        // Find the admin by adminid (stored in session)
        $admin = Admin::where('adminid', session('adminid'))->first();

        if (!$admin) {
            return redirect()->route('login')->withErrors('Admin not found.');
        }

        // Check if the current password matches (compare plaintext password)
        if ($request->currentPassword !== $admin->password) {
            return redirect()->back()->withErrors(['currentPassword' => 'Current password is incorrect.']);
        }

        // Update the admin details
        $admin->username = $request->username;
        $admin->contact_no = $request->contact_no;
        $admin->email = $request->email;

        // If a new password is provided and current password is correct, update the password
        if ($request->newPassword) {
            $admin->password = $request->newPassword; 
        }

        $admin->save();

        // Redirect back with success message
        return redirect()->route('Sidebar.admin')->with('success', 'Profile updated successfully');
    }

}



