<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payments;
use App\Models\User;

class Paymenthistory extends Controller
{
    public function report()
    {
        if (!session()->has('adminid')) {
            return redirect()->route('Login.indexs')->withErrors('You must log in to access this page.');
        }

        // Retrieve all payments globally, sorted by `date_of_payment` (latest first)
        $payments = Payments::with(['user', 'user.plan']) 
            ->orderBy('date_of_payment', 'desc') 
            ->get();

        return view('Sidebar.paymenthistory', compact('payments'));
    }

    public function calculateTotal(Request $request)
    {
        // Retrieve start and end dates from the request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Calculate total, ensuring a default value of 0 if no results are found
        $total = Payments::whereBetween('date_of_payment', [$startDate, $endDate])->sum('price') ?? 0;

        // Return the total as a JSON response
        return response()->json(['total' => (float) $total]);
    }

}
