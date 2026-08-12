<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function store(Request $request, $jobId)
    {
        $existingApplication = JobApplication::where('user_id', auth()->id())
            ->where('job_id', $jobId)
            ->first();

        if (!$existingApplication) {
            JobApplication::create([
                'user_id' => auth()->id(),
                'job_id' => $jobId,
            ]);
        }

        return redirect('/jobs/' . $jobId);
    }

    public function cancel($jobId)
    {
        JobApplication::where('user_id', auth()->id())
            ->where('job_id', $jobId)
            ->delete();

        return redirect('/jobs/' . $jobId);
    }

    public function index()
{
    $applications = JobApplication::with('job')
        ->where('user_id', auth()->id())
        ->get();

    return view('job_applications.index', compact('applications'));
} 
} 