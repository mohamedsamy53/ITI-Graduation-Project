@extends('layouts.app')

@section('title', 'Applications')

@section('content')

<div class="py-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <div class="text-primary fw-semibold mb-1">
                ADMIN PANEL
            </div>

            <h1 class="fw-bold mb-2">
                Applications
            </h1>

            <p class="text-muted mb-0">
                Review all job applications submitted by candidates.
            </p>
        </div>

        <a href="/admin/candidates" class="btn btn-outline-primary">
            View Candidates
        </a>

    </div>


    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    📋
                </div>

                <div>
                    <div class="text-muted small">
                        Total Applications
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $applications->count() }}
                    </h3>
                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    👤
                </div>

                <div>
                    <div class="text-muted small">
                        Candidates
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $applications->pluck('user_id')->unique()->count() }}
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
                        Jobs Applied For
                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $applications->pluck('job_id')->unique()->count() }}
                    </h3>
                </div>

            </div>

        </div>

    </div>


    <div class="admin-panel">

        <div class="admin-panel-header">

            <div>
                <h4 class="fw-bold mb-1">
                    All Applications
                </h4>

                <p class="text-muted mb-0">
                    Candidate applications received through Jobify.
                </p>
            </div>

        </div>


        @forelse ($applications as $application)

            <div class="application-card">

                <div class="row align-items-center g-4">

                    <div class="col-lg-4">

                        <div class="d-flex align-items-center gap-3">

                            <div class="candidate-avatar">
                                {{ strtoupper(substr($application->user->name, 0, 1)) }}
                            </div>

                            <div>

                                <h5 class="fw-bold mb-1">
                                    {{ $application->user->name }}
                                </h5>

                                <div class="text-muted small">
                                    {{ $application->user->email }}
                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-lg-4">

                        <div class="text-muted small mb-1">
                            Applied For
                        </div>

                        <div class="fw-semibold">
                            💼 {{ $application->job->title }}
                        </div>

                    </div>


                    <div class="col-lg-4">

                        <div class="text-muted small mb-1">
                            Application Date
                        </div>

                        <div class="fw-semibold">
                            {{ $application->created_at->format('M d, Y') }}
                        </div>

                        <div class="text-muted small">
                            {{ $application->created_at->format('h:i A') }}
                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-state">

                <div class="empty-icon">
                    📭
                </div>

                <h4 class="fw-bold">
                    No Applications Yet
                </h4>

                <p class="text-muted mb-0">
                    There are currently no job applications.
                </p>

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

    .admin-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        overflow: hidden;
    }

    .admin-panel-header {
        padding: 24px;
        border-bottom: 1px solid #e5e7eb;
    }

    .application-card {
        padding: 24px;
        border-bottom: 1px solid #f1f5f9;
        transition: 0.2s ease;
    }

    .application-card:last-child {
        border-bottom: none;
    }

    .application-card:hover {
        background: #f8fafc;
    }

    .candidate-avatar {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: bold;
    }

    .empty-state {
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

    @media (max-width: 768px) {

        .application-card {
            padding: 20px;
        }

    }

</style>

@endsection