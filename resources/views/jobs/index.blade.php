@extends('layouts.app')

@section('title', 'Jobs')

@section('content')

<div class="hero">

    <h1>Find Your Next Opportunity</h1>

    <p>
        Discover jobs that match your skills and career goals.
    </p>

    @auth

        @if (auth()->user()->role === 'admin')

            <a href="/jobs/create" class="btn btn-light mt-3">
                Create New Job
            </a>

        @endif

    @else

        <div class="mt-4">

            <a href="/login" class="btn btn-light me-2">
                Login
            </a>

            <a href="/register" class="btn btn-outline-light">
                Register
            </a>

        </div>

    @endauth

</div>


<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Available Jobs
        </h2>

        <p class="text-muted mb-0">
            Explore the latest opportunities.
        </p>

    </div>

</div>


<div class="row g-4">

    @foreach ($jobs as $job)

        <div class="col-lg-4 col-md-6">

            <div class="job-card">

                <div class="job-title mb-2">
                    {{ $job->title }}
                </div>


                <div class="job-meta mb-3">

                    📍 {{ $job->location }}

                    &nbsp; • &nbsp;

                    💼 {{ $job->work_type }}

                </div>


                <p class="text-muted">

                    {{ \Illuminate\Support\Str::limit($job->description, 120) }}

                </p>


                <div class="mb-3">

                    @foreach (explode(',', $job->required_skills) as $skill)

                        <span class="skill-badge">
                            {{ trim($skill) }}
                        </span>

                    @endforeach

                </div>


                <div class="mb-3">

                    <strong>
                        💰 {{ $job->salary ?? 'Not specified' }}
                    </strong>

                </div>


                <div class="job-meta mb-3">

                    Application deadline:
                    {{ $job->application_deadline }}

                </div>


                <div class="d-flex gap-2 flex-wrap">

                    <a
                        href="/jobs/{{ $job->id }}"
                        class="btn btn-primary btn-sm"
                    >
                        View Details
                    </a>


                    @auth

                        @if (auth()->user()->role === 'candidate')

                            <form
                                action="/jobs/{{ $job->id }}/apply"
                                method="POST"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-outline-success btn-sm"
                                >
                                    Apply
                                </button>

                            </form>

                        @endif


                        @if (auth()->user()->role === 'admin')

                            <a
                                href="/jobs/{{ $job->id }}/edit"
                                class="btn btn-outline-secondary btn-sm"
                            >
                                Edit
                            </a>


                            <form
                                action="/jobs/{{ $job->id }}"
                                method="POST"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger btn-sm"
                                >
                                    Delete
                                </button>

                            </form>

                        @endif

                    @endauth

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection