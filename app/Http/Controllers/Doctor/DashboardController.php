<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\HealthRecord; // Import HealthRecord
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth

class DashboardController extends Controller
{
    public function index()
    {
        $patients = User::where('role', 'patient')->orderBy('name')->get();
        return view('doctor.dashboard', ['patients' => $patients]);
    }

    public function showPatientRecords(User $patient)
    {
        $healthRecords = $patient->healthRecords()->with('doctor')->orderBy('created_at', 'desc')->get();
        return view('doctor.patient_records', [
            'patient' => $patient,
            'healthRecords' => $healthRecords,
        ]);
    }

    // Replace the storePatientRecord method one last time with this
public function storePatientRecord(Request $request, User $patient)
{
    $request->validate([
        'details' => 'required|string|min:10',
        'report_file' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
    ]);

    $filePath = null;
    if ($request->hasFile('report_file')) {
        $filePath = $request->file('report_file')->store('reports', 'public');
    }

    $recordData = $patient->id . $request->details . now();
    $recordHash = hash('sha256', $recordData);

    // We assign the new record to a variable
    $record = HealthRecord::create([
        'patient_id' => $patient->id,
        'doctor_id' => auth()->id(),
        'details' => $request->details,
        'record_hash' => $recordHash,
        'file_path' => $filePath,
    ]);

    // If the request is AJAX, return a JSON response
    if ($request->ajax()) {
        // We load the 'doctor' relationship to get the name
        $record->load('doctor'); 
        return response()->json([
            'success' => true,
            'message' => 'Health record added successfully!',
            'record' => $record // Send the new record data back
        ]);
    }
    
    // For non-AJAX requests, do the old redirect
    return back()->with('success', 'Health record added successfully!');
}
}