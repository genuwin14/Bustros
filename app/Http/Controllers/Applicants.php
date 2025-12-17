<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class Applicants extends Controller
{

    public function applicants()
    {
        $applicants = Applicant::where('status', 0)->get();  // Pending applicants
        $approvedApplicants = Applicant::where('status', 1)->get();  // Approved applicants

        return view('Sidebar.applicants', compact('applicant s', 'approvedApplicants'));
    }

    public function approve($id)
    {
        $applicant = Applicant::findOrFail($id);
        $applicant->status = 1; // Set status to Approved
        $applicant->save();

        return redirect()->route('applicants')->with('success', 'Applicant approved successfully!');
    }

    public function deny($id)
    {
        $applicant = Applicant::findOrFail($id);
        $applicant->delete(); // Delete the applicant

        return redirect()->route('applicants')->with('success', 'Applicant denied successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'age' => 'required|integer',
            'gender' => 'required|string',
            'address' => 'required|string',
            'contact' => 'required|string|max:15',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        } else {
            $resumePath = null;
        }

        // Save applicant data
        Applicant::create([
            'firstname' => $request->firstname,
            'middlename' => $request->middlename,
            'lastname' => $request->lastname,
            'age' => $request->age,
            'gender' => $request->gender,
            'address' => $request->address,
            'contact' => $request->contact,
            'resume' => $resumePath,
            'status' => 0, // Default status: Pending
        ]);

        return redirect()->back()->with('toast', ['type' => 'success', 'message' => 'Application submitted successfully!']);
    }

}
