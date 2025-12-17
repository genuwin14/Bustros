<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendVerificationCode;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin;

class Login extends Controller
{
    public function showLoginForm()
    {
        return view('Login.index');
    }

    public function Signup()
    {
        return view('Login.signup');
    }

    public function store(Request $request)
    {
        // Validate input fields and files
        $validatedData = $request->validate([
            'username' => 'required|unique:user',
            'email' => ['required', 'email', 'regex:/@gmail\.com$/', 'unique:user'],
            'password' => 'required|confirmed',
            'terms' => 'required',
            'cp_no' => 'required',
            'address' => 'required',
            'front_id' => 'required|file|mimes:jpeg,png,jpg|max:25600',
            'back_id' => 'required|file|mimes:jpeg,png,jpg|max:25600',
        ]);

        // Store the uploaded ID files temporarily
        $frontIdPath = $request->file('front_id')->store('ids', 'public');
        $backIdPath = $request->file('back_id')->store('ids', 'public');

        $frontIdFilename = basename($frontIdPath);
        $backIdFilename = basename($backIdPath);

        // Generate a verification code
        $verificationCode = rand(100000, 999999);

        // Store all necessary info in session (including hashed password and filenames)
        $request->session()->put('user_data', [
            'username' => $validatedData['username'],
            'email' => $validatedData['email'],
            'cp_no' => $validatedData['cp_no'],
            'address' => $validatedData['address'],
            'front_id' => $frontIdFilename,
            'back_id' => $backIdFilename,
            'verification_code' => $verificationCode,
        ]);

        $request->session()->put('hashed_password', bcrypt($validatedData['password']));

        // Send the email with the code
        Mail::to($validatedData['email'])->send(new SendVerificationCode($verificationCode));

        // Redirect to verification page
        return redirect()->route('verify-code-form');
    }

    public function verifyCodeForm()
    {
        return view('Login.verify_code');
    }

    public function verifyCode(Request $request)
    {
        // Validate the code input
        $request->validate(['verification_code' => 'required']);

        // Get the user data and verification code from session
        $userData = $request->session()->get('user_data');
        $hashedPassword = $request->session()->get('hashed_password');

        if (!$userData || !$hashedPassword) {
            return redirect()->route('Login.indexs')->withErrors(['error' => 'Session expired. Please sign up again.']);
        }

        if ($request->input('verification_code') == $userData['verification_code']) {
            // Verification successful, save the user to the database
            $user = User::create([
                'username' => $userData['username'],
                'email' => $userData['email'],
                'password' => $hashedPassword, // Store hashed password
                'cp_no' => $userData['cp_no'],
                'address' => $userData['address'],
                'role' => 'customer', // You can define a default role if needed
            ]);

            // Check if the user was created successfully
            if ($user) {
                // Clear the session data
                $request->session()->forget(['user_data', 'hashed_password']);

                // Redirect to login page with success message
                return redirect()->route('Login.indexs')->with('success', 'Registration successful!');
            } else {
                return redirect()->back()->withErrors(['error' => 'User registration failed.']);
            }
        } else {
            return redirect()->back()->withErrors(['verification_code' => 'Invalid verification code.']);
        }
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('username', 'password');
        $role = $request->input('role');

        if ($role === 'customer') {
            $user = User::where('username', $credentials['username'])->first();
            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return back()->withErrors(['username' => 'Invalid username or password.'])->withInput();
            }

            session()->regenerate(); // Regenerate session ID for security

            session([
                'id' => $user->id,
                'username' => $user->username,
                'role' => 'customer'
            ]);

            return redirect()->route('home');
        } elseif ($role === 'admin') {
            $admin = Admin::where('username', $credentials['username'])->first();
            if (!$admin || $credentials['password'] !== $admin->password) {
                return back()->withErrors(['username' => 'Invalid username or password.'])->withInput();
            }

            session()->regenerate();

            session([
                'adminid' => $admin->adminid,
                'username' => $admin->username,
                'role' => 'admin'
            ]);

            return redirect()->route('Sidebar.dashboard');
        }
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['id', 'adminid', 'username', 'role']);
        $request->session()->regenerateToken();

        // return view('loading');
        return redirect('/login')->with('message', 'Logged out successfully.');
    }

}

