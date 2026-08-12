@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-9">

        <div class="mb-4">

            <h1 class="fw-bold">
                My Profile
            </h1>

            <p class="text-muted">
                Manage your personal information and professional profile.
            </p>

        </div>


        <div class="bg-white rounded-4 shadow-sm border p-4 p-md-5">

            <div class="d-flex align-items-center mb-4">

                <div
                    class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                    style="width: 80px; height: 80px; font-size: 30px;"
                >
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="ms-3">

                    <h3 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h3>

                    <p class="text-muted mb-0">
                        {{ $user->email }}
                    </p>

                </div>

            </div>


            <hr class="mb-4">


            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form action="/profile" method="POST">

                @csrf
                @method('PUT')


                <h5 class="fw-bold mb-3">
                    Personal Information
                </h5>


                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $user->name }}"
                            disabled
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            value="{{ $user->email }}"
                            disabled
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Age
                        </label>

                        <input
                            type="number"
                            name="age"
                            class="form-control"
                            value="{{ old('age', $user->age) }}"
                            min="1"
                            max="100"
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $user->phone) }}"
                        >

                    </div>

                </div>


                <h5 class="fw-bold mb-3 mt-5">
                    Professional Information
                </h5>


                <div class="mb-3">

                    <label class="form-label">
                        Job Title
                    </label>

                    <input
                        type="text"
                        name="job_title"
                        class="form-control"
                        placeholder="e.g. PHP Developer"
                        value="{{ old('job_title', $user->job_title) }}"
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Skills
                    </label>

                    <textarea
                        name="skills"
                        class="form-control"
                        rows="3"
                        placeholder="PHP, Laravel, MySQL, JavaScript"
                    >{{ old('skills', $user->skills) }}</textarea>

                    <small class="text-muted">
                        Separate your skills with commas.
                    </small>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Profile Description
                    </label>

                    <textarea
                        name="profile_description"
                        class="form-control"
                        rows="5"
                        placeholder="Tell employers about yourself..."
                    >{{ old('profile_description', $user->profile_description) }}</textarea>

                </div>


                <h5 class="fw-bold mb-3 mt-5">
                    Profile & Resume
                </h5>


                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Profile Image
                        </label>

                        <input
                            type="text"
                            name="profile_image"
                            class="form-control"
                            placeholder="Image URL"
                            value="{{ old('profile_image', $user->profile_image) }}"
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Resume
                        </label>

                        <input
                            type="text"
                            name="resume"
                            class="form-control"
                            placeholder="Resume URL"
                            value="{{ old('resume', $user->resume) }}"
                        >

                    </div>

                </div>


                <div class="d-flex justify-content-between align-items-center mt-5">

                    <a
                        href="/jobs"
                        class="btn btn-outline-secondary"
                    >
                        ← Back to Jobs
                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary px-4"
                    >
                        Update Profile
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection