<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $role = Auth::user()->role;

        if ($role == 'patient') {
            return redirect()->route('patient.dashboard');
        } elseif ($role == 'doctor') {
            return redirect()->route('doctor.dashboard');
        } else {
            // Default redirect or error page if role is not set
            return redirect('/');
        }
    }
}