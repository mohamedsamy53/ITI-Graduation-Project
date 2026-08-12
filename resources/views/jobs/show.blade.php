@extends('layouts.app')

@section('title', $job->title)

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-9">

        <div class="bg-white rounded-4 shadow-sm border p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-start mb-4">

                <div>

                    <h1 class="fw-bold mb-2">
                        {{ $job->title }}
                    </h1>

                    <p class="text-muted mb-0">
                        📍 {{ $job->location }}
                        &nbsp; • &nbsp;
                        💼 {{ $job->work_type }}
                    </p>

                </div>

                <a
                    href="/jobs"
                    class="btn btn-outline-secondary btn-sm"
                >
                    ← Back to Jobs
                </a>

            </div>


            <hr>


            <div class="mb-4">

                <h4 class="fw-bold mb-3">
                    Job Description
                </h4>

                <p class="text-muted">
                    {{ $job->description }}
                </p>

            </div>


            <div class="mb-4">

                <h4 class="fw-bold mb-3">
                    Required Skills
                </h4>

                @foreach (explode(',', $job->required_skills) as $skill)

                    <span class="skill-badge">
                        {{ trim($skill) }}
                    </span>

                @endforeach

            </div>


            <div class="row g-4 mb-4">

                <div class="col-md-6">

                    <div class="bg-light rounded-3 p-3">

                        <small class="text-muted d-block">
                            Category
                        </small>

                        <strong>
                            {{ $job->category }}
                        </strong>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="bg-light rounded-3 p-3">

                        <small class="text-muted d-block">
                            Location
                        </small>

                        <strong>
                            {{ $job->location }}
                        </strong>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="bg-light rounded-3 p-3">

                        <small class="text-muted d-block">
                            Work Type
                        </small>

                        <strong>
                            {{ $job->work_type }}
                        </strong>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="bg-light rounded-3 p-3">

                        <small class="text-muted d-block">
                            Salary
                        </small>

                        <strong>
                            {{ $job->salary ?? 'Not specified' }}
                        </strong>

                    </div>

                </div>

            </div>


            <div class="alert alert-warning">

                <strong>
                    Application Deadline:
                </strong>

                {{ $job->application_deadline }}

            </div>


            <div class="d-flex gap-2 flex-wrap mt-4">

                @auth

                    @if (auth()->user()->role === 'candidate')

                        <form
                            action="/jobs/{{ $job->id }}/apply"
                            method="POST"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-primary px-4"
                            >
                                Apply Now
                            </button>

                        </form>

                    @endif


                    @if (auth()->user()->role === 'admin')

                        <a
                            href="/jobs/{{ $job->id }}/edit"
                            class="btn btn-outline-secondary px-4"
                        >
                            Edit Job
                        </a>


                        <form
                            action="/jobs/{{ $job->id }}"
                            method="POST"
                        >

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-outline-danger px-4"
                            >
                                Delete Job
                            </button>

                        </form>

                    @endif

                @else

                    <a
                        href="/login"
                        class="btn btn-primary px-4"
                    >
                        Login to Apply
                    </a>

                @endauth

            </div>

        </div>

    </div>

</div>

@endsection