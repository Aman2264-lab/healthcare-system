<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import the Auth facade

class DashboardController extends Controller
{
    public function index()
    {
        // Get the currently authenticated user (the patient)
        $patient = Auth::user();

        // Fetch the health records belonging to this patient
        // We use with('doctor') to also load the doctor's information efficiently
        // The records are ordered by the newest first
        $healthRecords = $patient->healthRecords()
                                 ->with('doctor')
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        // Pass the records to the view
        return view('patient.dashboard', ['healthRecords' => $healthRecords]);
    }
}