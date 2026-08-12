@extends('layouts.app')

@section('title', 'Candidates')

@section('content')

<div class="py-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>

            <div class="text-primary fw-semibold mb-1">
                ADMIN PANEL
            </div>

            <h1 class="fw-bold mb-2">
                Candidates
            </h1>

            <p class="text-muted mb-0">
                Explore candidate profiles and professional information.
            </p>

        </div>


        <a
            href="/jobs"
            class="btn btn-outline-primary"
        >
            Back to Jobs
        </a>

    </div>


    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    👥
                </div>

                <div>

                    <div class="text-muted small">
                        Total Candidates
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $candidates->count() }}
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    💼
                </div>

                <div>

                    <div class="text-muted small">
                        With Job Title
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $candidates->whereNotNull('job_title')->where('job_title', '!=', '')->count() }}
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    🛠️
                </div>

                <div>

                    <div class="text-muted small">
                        With Skills
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $candidates->whereNotNull('skills')->where('skills', '!=', '')->count() }}
                    </h3>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4">

        @forelse ($candidates as $candidate)

            <div class="col-lg-6">

                <div class="candidate-card">

                    <div class="d-flex align-items-start gap-3">

                        <div class="candidate-avatar">

                            {{ strtoupper(substr($candidate->name, 0, 1)) }}

                        </div>


                        <div class="flex-grow-1">

                            <div class="d-flex flex-wrap align-items-center gap-2">

                                <h4 class="fw-bold mb-0">
                                    {{ $candidate->name }}
                                </h4>

                                <span class="candidate-badge">
                                    Candidate
                                </span>

                            </div>


                            <div class="text-muted small mt-1">
                                {{ $candidate->email }}
                            </div>

                        </div>

                    </div>


                    <div class="candidate-divider"></div>


                    <div class="row g-3">


                        <div class="col-sm-6">

                            <div class="candidate-info">

                                <div class="info-label">
                                    Age
                                </div>

                                <div class="info-value">
                                    {{ $candidate->age ?? 'Not provided' }}
                                </div>

                            </div>

                        </div>


                        <div class="col-sm-6">

                            <div class="candidate-info">

                                <div class="info-label">
                                    Job Title
                                </div>

                                <div class="info-value">
                                    {{ $candidate->job_title ?? 'Not provided' }}
                                </div>

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="candidate-info">

                                <div class="info-label">
                                    Phone
                                </div>

                                <div class="info-value">
                                    {{ $candidate->phone ?? 'Not provided' }}
                                </div>

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="candidate-info">

                                <div class="info-label">
                                    Profile Description
                                </div>

                                <div class="info-description">

                                    {{ $candidate->profile_description ?? 'No profile description provided.' }}

                                </div>

                            </div>

                        </div>


                        <div class="col-12">

                            <div class="candidate-info">

                                <div class="info-label">
                                    Skills
                                </div>

                                <div class="skills-container">

                                    @if ($candidate->skills)

                                        @foreach (explode(',', $candidate->skills) as $skill)

                                            @if (trim($skill) !== '')

                                                <span class="skill-badge">

                                                    {{ trim($skill) }}

                                                </span>

                                            @endif

                                        @endforeach

                                    @else

                                        <span class="text-muted small">
                                            No skills provided.
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>


                    </div>


                    <div class="candidate-footer">

                        <span class="text-muted small">
                            Candidate Profile
                        </span>

                        <a
                            href="/profile"
                            class="btn btn-sm btn-outline-primary"
                        >
                            View Platform
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="empty-state">

                    <div class="empty-icon">
                        👥
                    </div>

                    <h4 class="fw-bold">
                        No Candidates Yet
                    </h4>

                    <p class="text-muted mb-0">
                        There are currently no candidate profiles available.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

</div>


<style>

    .admin-stat-card {

        background: #ffffff;

        border: 1px solid #e5e7eb;

        border-radius: 16px;

        padding: 22px;

        display: flex;

        align-items: center;

        gap: 16px;

        height: 100%;

        transition: 0.2s ease;

    }


    .admin-stat-card:hover {

        transform: translateY(-3px);

        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);

    }


    .admin-stat-icon {

        width: 50px;

        height: 50px;

        border-radius: 14px;

        background: #eff6ff;

        color: #2563eb;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 22px;

    }


    .candidate-card {

        background: #ffffff;

        border: 1px solid #e5e7eb;

        border-radius: 18px;

        padding: 25px;

        height: 100%;

        transition: 0.2s ease;

    }


    .candidate-card:hover {

        transform: translateY(-4px);

        box-shadow: 0 15px 30px rgba(16, 24, 40, 0.08);

    }


    .candidate-avatar {

        width: 58px;

        height: 58px;

        min-width: 58px;

        border-radius: 17px;

        background: linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

        color: #ffffff;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 23px;

        font-weight: bold;

    }


    .candidate-badge {

        background: #eff6ff;

        color: #2563eb;

        border-radius: 20px;

        padding: 5px 10px;

        font-size: 11px;

        font-weight: 700;

    }


    .candidate-divider {

        height: 1px;

        background: #eef0f3;

        margin: 22px 0;

    }


    .candidate-info {

        background: #f8fafc;

        border-radius: 12px;

        padding: 13px 15px;

        height: 100%;

    }


    .info-label {

        color: #667085;

        font-size: 12px;

        font-weight: 600;

        margin-bottom: 5px;

    }


    .info-value {

        color: #111827;

        font-weight: 600;

        font-size: 14px;

    }


    .info-description {

        color: #475467;

        font-size: 14px;

        line-height: 1.6;

    }


    .skills-container {

        margin-top: 3px;

    }


    .skill-badge {

        display: inline-block;

        background: #eef4ff;

        color: #2563eb;

        border-radius: 20px;

        padding: 6px 11px;

        margin: 3px 3px 3px 0;

        font-size: 12px;

        font-weight: 600;

    }


    .candidate-footer {

        border-top: 1px solid #eef0f3;

        margin-top: 22px;

        padding-top: 18px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

    }


    .empty-state {

        background: #ffffff;

        border: 1px solid #e5e7eb;

        border-radius: 18px;

        text-align: center;

        padding: 70px 20px;

    }


    .empty-icon {

        width: 70px;

        height: 70px;

        margin: 0 auto 18px;

        border-radius: 20px;

        background: #eff6ff;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 30px;

    }


</style>

@endsection