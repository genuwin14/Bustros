<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Exception;

class PlanController extends Controller
{
    public function plan(Request $request)
    {
        $userId = $request->session()->get('id'); // Use ID instead of email
        if (!$userId) {
            return redirect()->back()->with('error', 'User session expired. Please login again.');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $latestPlan = Plan::where('user_id', $user->id)->orderBy('planid', 'desc')->first();

        if ($latestPlan) {
            Log::info('Latest plan ID for user: ' . $latestPlan->id);

            if (now()->greaterThan($latestPlan->date_expiration)) {
                $latestPlan->status = 'expired';
                $latestPlan->save();
            }

            $status = $latestPlan->status;
            $user->setRelation('plan', $latestPlan);

            // Store data in session again (so it persists after logout)
            $request->session()->put([
                'plan'            => $latestPlan->plan,
                'firstname'       => $user->firstname,
                'lastname'        => $user->lastname,
                'mobile_number'   => $user->mobile_number,
                'address'         => $latestPlan->address,
                'payment_method'  => $latestPlan->payment_method,
                'dateofplan'      => $latestPlan->dateofplan->toDateString(),
                'date_expiration' => $latestPlan->date_expiration->toDateString(),
                'status'          => $status
            ]);
        }

        Log::info('Session data after plan(): ', session()->all());

        if (isset($latestPlan) && now()->greaterThan($latestPlan->date_expiration)) {
            return view('membership.register', compact('user'))->with('status', 'expired');
        }

        return view('membership.register', compact('user'))->with('status', session('status'));
    }

    public function saveMembership(Request $request)
    {
        // Validate the request
        $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'mobile_number' => 'required|string',
            'address' => 'required|string',
            'plan' => 'required|in:2599,1599,300',
            'payment_method' => 'required|in:GCASH,WALK-IN',
            'email' => 'required|email|exists:user,email', // Ensure email exists in users table
        ]);

        try {
            // Find the user based on the email
            $user = User::where('email', $request->email)->first();

            // Check if the user already has an active plan
            $existingPlan = Plan::where('user_id', $user->id) // Use 'user_id' to reference the user
                                ->where('date_expiration', '>', now())
                                ->first();

            if ($existingPlan) {
                // Update the latest plan if the user already has an active plan
                $existingPlan->status = 'expired'; // Set the previous plan to expired
                $existingPlan->save();
            }

            // Set default validity to "1 month"
            $validity = '1 month';
            $dateOfPlan = Carbon::now(); // Get the current date (e.g., 2025-03-15)
            
            // Set expiration to exactly 1 month from the date of the plan
            $dateExpiration = $dateOfPlan->copy()->addMonth(); // Expiration set to 1 month later (e.g., 2025-04-15)

            // Create a new plan entry with status set to 'pending'
            Plan::create([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'mobile_number' => $request->mobile_number,
                'address' => $request->address,
                'plan' => $request->plan,
                'validity' => $validity,
                'payment_method' => $request->payment_method,
                'dateofplan' => $dateOfPlan, // Save the current date as the plan date
                'date_expiration' => $dateExpiration, // Save the expiration date as 1 month from now
                'status' => 'pending',  // Set default status to pending
                'user_id' => $user->id, // Correctly associate the plan with the user
            ]);

            // Store the plan details in the session to persist across refreshes
            $request->session()->put([
                'email' => $request->email,
                'plan' => $request->plan,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'mobile_number' => $request->mobile_number,
                'address' => $request->address,
                'payment_method' => $request->payment_method,
                'date_expiration' => $dateExpiration->toDateString(), // Store the expiration date as a string
            ]);

            return redirect()->back()->with('success', 'Membership plan applied successfully.');
        } catch (Exception $e) {
            return back()->with('error', 'An error occurred while applying the membership.');
        }
    }
    
}
