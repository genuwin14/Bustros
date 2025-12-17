<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use App\Models\Payments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Payment extends Controller
{

    public function payment() 
    {
        if (!session()->has('adminid')) {
            return redirect()->route('Login.indexs')->withErrors('You must log in to access this page.');
        }
    
        // Fetch users who have at least one pending plan
        $users = User::whereHas('plan', function ($query) {
            $query->where('status', 'Pending'); // Only pending plans
        })->with(['plan' => function ($query) {
            $query->where('status', 'Pending'); 
        }])->get();
    
        // Fetch all available plans (to avoid undefined $plans error)
        $plans = Plan::all();
    
        return view('Sidebar.payment', compact('users', 'plans'));
    }
    
    public function updatePaymentStatus($planId) 
    {
        // Find the plan by ID and update the status to 'paid'
        $plan = Plan::findOrFail($planId);
        $plan->status = 'paid';
        $plan->save();
    
        return redirect()->route('payment')->with('success', 'Payment status updated to Paid.');
    }

    public function savePayment(Request $request)
    {
        // Validate input data
        $request->validate([
            'id' => 'required|exists:user,id',
            'plan' => 'required|string',
            'price' => 'required|numeric',
            'date_of_payment' => 'required|date',
        ]);

        $user = User::findOrFail($request->id);

        // Check if the user already has a plan of the selected type
        $plan = Plan::where('plan', $request->plan)->where('user_id', $user->id)->first();

        // If no specific plan exists for this user, create a new one
        if (!$plan) {
            $plan = new Plan();
            $plan->user_id = $user->id;
            $plan->plan = $request->plan;
            $plan->validity = '1 month';
            $plan->dateofplan = $request->date_of_payment;
            $plan->date_expiration = Carbon::parse($request->date_of_payment)->addMonth(); // Set expiration to 1 month after date_of_payment
            $plan->save();
        }

        // If the plan already exists, we only update the expiration date
        else {
            // Update expiration based on price or fixed logic
            $currentDateExpiration = $plan->date_expiration ? Carbon::parse($plan->date_expiration) : Carbon::now();

            // Here we simply add 1 month for each payment made
            $newDateExpiration = $currentDateExpiration->addMonth(); // Expiration updated to 1 month ahead

            // Save the updated expiration date
            $plan->date_expiration = $newDateExpiration;
            $plan->save();
        }

        // Record the payment
        $payment = new Payments();
        $payment->user_id = $user->id;
        $payment->planid = $plan->planid; // Ensure correct primary key
        $payment->price = $request->price;
        $payment->date_of_payment = $request->date_of_payment;
        $payment->save();

        return redirect()->route('payment')->with('success', 'Payment added successfully! Plan expiration updated.');
    }
    
}
