@extends('layouts.app')

@section('title', 'Create Job')

@section('content')

<div class="py-5">

    <div class="row justify-content-center">

        <div class="col-xl-9 col-lg-10">

            <div class="mb-4">

                <div class="text-primary fw-semibold mb-1">
                    ADMIN PANEL
                </div>

                <h1 class="fw-bold mb-2">
                    Create New Job
                </h1>

                <p class="text-muted mb-0">
                    Add a new opportunity and help candidates find their next career move.
                </p>

            </div>


            <div class="create-job-card">

                <div class="create-job-header">

                    <div class="create-job-icon">
                        💼
                    </div>

                    <div>
                        <h4 class="fw-bold mb-1">
                            Job Information
                        </h4>

                        <p class="text-muted mb-0">
                            Fill in the details of the position you want to publish.
                        </p>
                    </div>

                </div>


                <form action="/jobs" method="POST">

                    @csrf


                    <div class="row g-4">


                        <div class="col-12">

                            <label class="form-label">
                                Job Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control job-input"
                                value="{{ old('title') }}"
                                placeholder="e.g. PHP Laravel Developer"
                            >

                            @error('title')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control job-input"
                                rows="5"
                                placeholder="Describe the role, responsibilities and expectations..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-12">

                            <label class="form-label">
                                Required Skills
                            </label>

                            <textarea
                                name="required_skills"
                                class="form-control job-input"
                                rows="3"
                                placeholder="PHP, Laravel, MySQL, Git"
                            >{{ old('required_skills') }}</textarea>

                            <div class="form-text">
                                Separate skills using commas.
                            </div>

                            @error('required_skills')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Category
                            </label>

                            <input
                                type="text"
                                name="category"
                                class="form-control job-input"
                                value="{{ old('category') }}"
                                placeholder="e.g. Web Development"
                            >

                            @error('category')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Location
                            </label>

                            <input
                                type="text"
                                name="location"
                                class="form-control job-input"
                                value="{{ old('location') }}"
                                placeholder="e.g. Cairo, Egypt"
                            >

                            @error('location')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Work Type
                            </label>

                            <select
                                name="work_type"
                                class="form-select job-input"
                            >

                                <option value="">
                                    Select Work Type
                                </option>

                                <option
                                    value="On Site"
                                    {{ old('work_type') == 'On Site' ? 'selected' : '' }}
                                >
                                    On Site
                                </option>

                                <option
                                    value="Remote"
                                    {{ old('work_type') == 'Remote' ? 'selected' : '' }}
                                >
                                    Remote
                                </option>

                                <option
                                    value="Hybrid"
                                    {{ old('work_type') == 'Hybrid' ? 'selected' : '' }}
                                >
                                    Hybrid
                                </option>

                            </select>

                            @error('work_type')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Salary
                            </label>

                            <div class="input-group">

                                <span class="input-group-text salary-prefix">
                                    $
                                </span>

                                <input
                                    type="number"
                                    name="salary"
                                    class="form-control job-input"
                                    value="{{ old('salary') }}"
                                    step="0.01"
                                    placeholder="e.g. 1200"
                                >

                            </div>

                            @error('salary')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Application Deadline
                            </label>

                            <input
                                type="date"
                                name="application_deadline"
                                class="form-control job-input"
                                value="{{ old('application_deadline') }}"
                            >

                            @error('application_deadline')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                    </div>


                    <div class="create-job-footer">

                        <a
                            href="/jobs"
                            class="btn btn-light border"
                        >
                            ← Back to Jobs
                        </a>


                        <button
                            type="submit"
                            class="btn btn-primary px-4"
                        >
                            Create Job
                        </button>

                    </div>


                </form>

            </div>

        </div>

    </div>

</div>


<style>

    .create-job-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(16, 24, 40, 0.04);
    }

    .create-job-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 25px;
        margin-bottom: 28px;
        border-bottom: 1px solid #eef0f3;
    }

    .create-job-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .job-input {
        border: 1px solid #d1d5db;
        border-radius: 11px;
        padding: 11px 13px;
        color: #111827;
        transition: 0.2s ease;
    }

    .job-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
    }

    textarea.job-input {
        resize: vertical;
    }

    .salary-prefix {
        background: #f8fafc;
        border-color: #d1d5db;
        color: #667085;
        font-weight: 600;
    }

    .create-job-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 1px solid #eef0f3;
    }

    .create-job-footer .btn {
        border-radius: 10px;
        font-weight: 600;
    }

    @media (max-width: 576px) {

        .create-job-card {
            padding: 20px;
            border-radius: 16px;
        }

        .create-job-header {
            align-items: flex-start;
        }

        .create-job-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .create-job-footer .btn {
            width: 100%;
        }

    }

</style>

@endsection