<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        try {

            $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $user = auth()->user();

            $jobs = Job::latest()->get();

            $jobsData = $jobs->map(function ($job) {
                return [
                    'title' => $job->title,
                    'description' => $job->description,
                    'skills' => $job->required_skills,
                    'category' => $job->category,
                    'location' => $job->location,
                    'work_type' => $job->work_type,
                    'salary' => $job->salary,
                    'deadline' => $job->application_deadline,
                ];
            });

            if ($user->role === 'admin') {

                $instructions = 'You are Jobify AI, an assistant for Jobify administrators.
                Help administrators manage and understand jobs, candidates, applications, and the Jobify website.
                You have access to real Jobify database information provided below.
                Use only the provided data and never invent statistics or candidates.
                Answer clearly, naturally, and briefly.';

                $candidates = User::where('role', 'candidate')->get();

                $candidatesData = $candidates->map(function ($candidate) {
                    return [
                        'name' => $candidate->name,
                        'email' => $candidate->email,
                        'age' => $candidate->age,
                        'job_title' => $candidate->job_title,
                        'skills' => $candidate->skills,
                    ];
                });

                $applications = JobApplication::with('user', 'job')->get();

                $applicationsData = $applications->map(function ($application) {
                    return [
                        'candidate' => $application->user?->name,
                        'email' => $application->user?->email,
                        'job' => $application->job?->title,
                        'applied_at' => $application->created_at,
                    ];
                });

                $prompt = $instructions
                    . "\n\nAvailable Jobify jobs:\n"
                    . json_encode($jobsData)
                    . "\n\nRegistered candidates:\n"
                    . json_encode($candidatesData)
                    . "\n\nJob applications:\n"
                    . json_encode($applicationsData)
                    . "\n\nAdmin question:\n"
                    . $request->message;

            } else {

                $instructions = 'You are Jobify AI, an assistant for Jobify candidates.
                Help candidates with jobs, applications, profiles, and using the website.
                Never reveal information about other candidates or their applications.
                Only discuss the current candidate profile and applications.
                Answer clearly, naturally, and briefly.';

                $applications = JobApplication::with('job')
                    ->where('user_id', $user->id)
                    ->get();

                $applicationsData = $applications->map(function ($application) {
                    return [
                        'job' => $application->job?->title,
                        'location' => $application->job?->location,
                        'work_type' => $application->job?->work_type,
                        'salary' => $application->job?->salary,
                        'applied_at' => $application->created_at,
                    ];
                });

                $profileData = [
                    'name' => $user->name,
                    'age' => $user->age,
                    'job_title' => $user->job_title,
                    'profile_description' => $user->profile_description,
                    'skills' => $user->skills,
                    'resume' => $user->resume,
                ];

                $prompt = $instructions
                    . "\n\nCurrent user profile:\n"
                    . json_encode($profileData)
                    . "\n\nAvailable Jobify jobs:\n"
                    . json_encode($jobsData)
                    . "\n\nCurrent user's applications only:\n"
                    . json_encode($applicationsData)
                    . "\n\nCandidate question:\n"
                    . $request->message;
            }

            $response = Http::timeout(30)
                ->post(
                    'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . env('GEMINI_API_KEY'),
                    [
                        'contents' => [
                            [
                                'parts' => [
                                    [
                                        'text' => $prompt
                                    ]
                                ]
                            ]
                        ]
                    ]
                );

            if ($response->failed()) {

                return response()->json([
                    'message' => 'GEMINI ERROR: ' . $response->body()
                ], 500);
            }

            $message = $response->json(
                'candidates.0.content.parts.0.text'
            );

            return response()->json([
                'message' => $message ?? 'Gemini returned an empty response.'
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'message' => 'LARAVEL ERROR: ' . $e->getMessage()
            ], 500);
        }
    }
}