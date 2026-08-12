<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobApplication;


class AdminController extends Controller
{
    public function candidates()
    {
        $candidates = User::where('role', 'candidate')->get();

        return view('admin.candidates', compact('candidates'));
    } 
    public function applications()
{
    $applications = JobApplication::with('user', 'job')->get();

    return view('admin.applications', compact('applications'));
} 
} 