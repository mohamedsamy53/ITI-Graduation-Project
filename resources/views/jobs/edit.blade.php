@extends('layouts.app')

@section('title', 'Edit Job')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9 col-xl-8">

            <div class="mb-4">
                <a href="/jobs" class="text-decoration-none text-primary">
                    ← Back to Jobs
                </a>

                <h1 class="fw-bold mt-3 mb-2">
                    Edit Job
                </h1>

                <p class="text-muted">
                    Update the job information and keep your opportunity details accurate.
                </p>
            </div>

            <div class="job-form-card">

                <form action="/jobs/{{ $job->id }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-md-12">

                            <label class="form-label">
                                Job Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ $job->title }}"
                                class="form-control form-control-lg"
                                placeholder="e.g. Laravel Developer"
                            >

                        </div>

                        <div class="col-md-12">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="5"
                                placeholder="Describe the job..."
                            >{{ $job->description }}</textarea>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label">
                                Required Skills
                            </label>

                            <textarea
                                name="required_skills"
                                class="form-control"
                                rows="3"
                                placeholder="PHP, Laravel, MySQL, JavaScript..."
                            >{{ $job->required_skills }}</textarea>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Category
                            </label>

                            <input
                                type="text"
                                name="category"
                                value="{{ $job->category }}"
                                class="form-control"
                                placeholder="e.g. Software Development"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Location
                            </label>

                            <input
                                type="text"
                                name="location"
                                value="{{ $job->location }}"
                                class="form-control"
                                placeholder="e.g. Cairo"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Work Type
                            </label>

                            <select
                                name="work_type"
                                class="form-select"
                            >

                                <option value="">
                                    Select Work Type
                                </option>

                                <option
                                    value="On Site"
                                    {{ $job->work_type === 'On Site' ? 'selected' : '' }}
                                >
                                    On Site
                                </option>

                                <option
                                    value="Remote"
                                    {{ $job->work_type === 'Remote' ? 'selected' : '' }}
                                >
                                    Remote
                                </option>

                                <option
                                    value="Hybrid"
                                    {{ $job->work_type === 'Hybrid' ? 'selected' : '' }}
                                >
                                    Hybrid
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Salary
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    EGP
                                </span>

                                <input
                                    type="number"
                                    name="salary"
                                    value="{{ $job->salary }}"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="12000"
                                >

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Application Deadline
                            </label>

                            <input
                                type="date"
                                name="application_deadline"
                                value="{{ $job->application_deadline }}"
                                class="form-control"
                            >

                        </div>

                    </div>

                    <div class="form-actions mt-5 pt-4">

                        <a
                            href="/jobs"
                            class="btn btn-light border px-4"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary px-5"
                        >
                            Update Job
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<style>

    .job-form-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select,
    .input-group-text {
        border-color: #dbe1ea;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        padding: 12px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.12);
    }

    .input-group .input-group-text {
        background: #f8fafc;
        color: #6b7280;
        font-weight: 600;
        border-radius: 10px 0 0 10px;
    }

    .input-group .form-control {
        border-radius: 0 10px 10px 0;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        border: none;
        border-radius: 10px;
        font-weight: 600;
        padding-top: 11px;
        padding-bottom: 11px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #4338ca);
    }

    .btn-light {
        border-radius: 10px;
        font-weight: 600;
        padding-top: 11px;
        padding-bottom: 11px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #eef0f4;
    }

    @media (max-width: 576px) {

        .job-form-card {
            padding: 22px;
            border-radius: 16px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn,
        .form-actions a {
            width: 100%;
            text-align: center;
        }

    }

</style>

@endsection