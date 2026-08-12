<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Register - Jobify</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            min-height: 100vh;
            background: #f5f7fb;
        }

        .register-wrapper {
            min-height: 100vh;
        }

        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .register-side {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 50px;
        }

        .register-side h1 {
            font-size: 40px;
            font-weight: 700;
        }

        .register-side p {
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.7;
        }

        .register-form {
            padding: 45px 50px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .btn-register {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }

        .brand {
            font-size: 24px;
            font-weight: 700;
        }

        @media (max-width: 768px) {

            .register-side {
                padding: 35px;
            }

            .register-side h1 {
                font-size: 32px;
            }

            .register-form {
                padding: 35px;
            }

        }

    </style>

</head>


<body>


<div class="container-fluid register-wrapper d-flex align-items-center">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9 col-lg-10">

                <div class="card register-card">

                    <div class="row g-0">


                        <!-- Left Side -->

                        <div class="col-md-5">

                            <div class="register-side h-100">

                                <div class="brand mb-5">
                                    Jobify
                                </div>

                                <h1>
                                    Start Your Journey
                                </h1>

                                <p class="mt-3">
                                    Create your account and discover
                                    new opportunities that match your
                                    skills and career goals.
                                </p>

                                <div class="mt-5">

                                    <div class="mb-3">
                                        ✓ Create your professional profile
                                    </div>

                                    <div class="mb-3">
                                        ✓ Discover job opportunities
                                    </div>

                                    <div>
                                        ✓ Apply for jobs easily
                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Register Form -->

                        <div class="col-md-7">

                            <div class="register-form">

                                <h2 class="fw-bold mb-2">
                                    Create Account
                                </h2>

                                <p class="text-muted mb-4">
                                    Fill in your information to get started.
                                </p>


                                @if ($errors->any())

                                    <div class="alert alert-danger">

                                        <ul class="mb-0">

                                            @foreach ($errors->all() as $error)

                                                <li>
                                                    {{ $error }}
                                                </li>

                                            @endforeach

                                        </ul>

                                    </div>

                                @endif


                                <form
                                    action="/register"
                                    method="POST"
                                >

                                    @csrf


                                    <!-- Name -->

                                    <div class="mb-3">

                                        <label
                                            for="name"
                                            class="form-label fw-semibold"
                                        >
                                            Full Name
                                        </label>

                                        <input
                                            type="text"
                                            id="name"
                                            name="name"
                                            class="form-control"
                                            placeholder="Enter your full name"
                                            value="{{ old('name') }}"
                                            required
                                        >

                                        @error('name')

                                            <div class="text-danger small mt-2">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>


                                    <!-- Email -->

                                    <div class="mb-3">

                                        <label
                                            for="email"
                                            class="form-label fw-semibold"
                                        >
                                            Email Address
                                        </label>

                                        <input
                                            type="email"
                                            id="email"
                                            name="email"
                                            class="form-control"
                                            placeholder="Enter your email"
                                            value="{{ old('email') }}"
                                            required
                                        >

                                        @error('email')

                                            <div class="text-danger small mt-2">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>


                                    <!-- Password -->

                                    <div class="mb-3">

                                        <label
                                            for="password"
                                            class="form-label fw-semibold"
                                        >
                                            Password
                                        </label>

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Create a password"
                                            required
                                        >

                                        @error('password')

                                            <div class="text-danger small mt-2">
                                                {{ $message }}
                                            </div>

                                        @enderror

                                    </div>


                                    <!-- Confirm Password -->

                                    <div class="mb-4">

                                        <label
                                            for="password_confirmation"
                                            class="form-label fw-semibold"
                                        >
                                            Confirm Password
                                        </label>

                                        <input
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            class="form-control"
                                            placeholder="Confirm your password"
                                            required
                                        >

                                    </div>


                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-register w-100"
                                    >
                                        Create Account
                                    </button>


                                </form>


                                <div class="text-center mt-4">

                                    <span class="text-muted">
                                        Already have an account?
                                    </span>

                                    <a
                                        href="/login"
                                        class="text-decoration-none fw-semibold"
                                    >
                                        Login
                                    </a>

                                </div>


                                <div class="text-center mt-3">

                                    <a
                                        href="/"
                                        class="text-muted text-decoration-none small"
                                    >
                                        ← Back to Home
                                    </a>

                                </div>

                            </div>

                        </div>


                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>