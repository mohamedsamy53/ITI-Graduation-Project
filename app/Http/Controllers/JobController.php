<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::all();

        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        Job::create([
            'title' => $request->title,
            'description' => $request->description,
            'required_skills' => $request->required_skills,
            'category' => $request->category,
            'location' => $request->location,
            'work_type' => $request->work_type,
            'salary' => $request->salary,
            'application_deadline' => $request->application_deadline,
        ]);

        return redirect('/jobs');
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);

        return view('jobs.edit', compact('job'));
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        $job->update([
            'title' => $request->title,
            'description' => $request->description,
            'required_skills' => $request->required_skills,
            'category' => $request->category,
            'location' => $request->location,
            'work_type' => $request->work_type,
            'salary' => $request->salary,
            'application_deadline' => $request->application_deadline,
        ]);

        return redirect('/jobs');
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);

        $job->delete();

        return redirect('/jobs');
    }
    public function show($id)
{
    $job = Job::findOrFail($id);

    return view('jobs.show', compact('job'));
} 
} 