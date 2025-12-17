<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class Members extends Controller
{
    public function member()
    {   
        if (!session()->has('adminid')) {
            // Redirect to the login page if the admin is not logged in
            return redirect()->route('Login.indexs')->withErrors('You must log in to access this page.');
        }
        $users = User::with('payments') 
            ->get(['id', 'username']); 
        return view('Sidebar.member', compact('users'));
    }

}

