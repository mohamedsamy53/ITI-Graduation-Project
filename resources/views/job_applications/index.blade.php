@extends('layouts.app')

@section('title', 'My Applications')

@section('content')

<div class="py-5">

    <div class="mb-4">
        <h1 class="fw-bold">My Applications</h1>

        <p class="text-muted">
            Track the jobs you have applied for.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($applications as $application)

            <div class="col-lg-6">

                <div class="job-card">

                    <h4 class="fw-bold">
                        {{ $application->job->title }}
                    </h4>

                    <p class="text-muted">
                        {{ $application->job->description }}
                    </p>

                    <div class="job-meta mb-3">
                        📍 {{ $application->job->location }}
                        &nbsp; • &nbsp;
                        💼 {{ $application->job->work_type }}
                    </div>

                    <a
                        href="/jobs/{{ $application->job->id }}"
                        class="btn btn-primary"
                    >
                        View Job
                    </a>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info">
                    You haven't applied for any jobs yet.
                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection