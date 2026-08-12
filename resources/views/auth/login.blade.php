<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login - Jobify</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            min-height: 100vh;
            background: #f5f7fb;
        }

        .login-wrapper {
            min-height: 100vh;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .login-side {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 50px;
        }

        .login-side h1 {
            font-size: 42px;
            font-weight: 700;
        }

        .login-side p {
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.7;
        }

        .login-form {
            padding: 50px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .btn-login {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }

        .brand {
            font-size: 24px;
            font-weight: 700;
        }

        @media (max-width: 768px) {

            .login-side {
                padding: 35px;
            }

            .login-side h1 {
                font-size: 32px;
            }

            .login-form {
                padding: 35px;
            }

        }

    </style>

</head>


<body>


<div class="container-fluid login-wrapper d-flex align-items-center">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9 col-lg-10">

                <div class="card login-card">

                    <div class="row g-0">


                        <!-- Left Side -->

                        <div class="col-md-5">

                            <div class="login-side h-100">

                                <div class="brand mb-5">
                                    Jobify
                                </div>

                                <h1>
                                    Welcome Back!
                                </h1>

                                <p class="mt-3">
                                    Find your next opportunity,
                                    connect with great companies,
                                    and take the next step in your career.
                                </p>

                                <div class="mt-5">

                                    <div class="mb-3">
                                        ✓ Discover new opportunities
                                    </div>

                                    <div class="mb-3">
                                        ✓ Apply for jobs easily
                                    </div>

                                    <div>
                                        ✓ Manage your professional profile
                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Login Form -->

                        <div class="col-md-7">

                            <div class="login-form">

                                <h2 class="fw-bold mb-2">
                                    Sign in
                                </h2>

                                <p class="text-muted mb-4">
                                    Enter your account details to continue.
                                </p>


                                @if ($errors->any())

                                    <div class="alert alert-danger">

                                        {{ $errors->first() }}

                                    </div>

                                @endif


                                <form
                                    action="/login"
                                    method="POST"
                                >

                                    @csrf


                                    <div class="mb-4">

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


                                    <div class="mb-4">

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
                                            placeholder="Enter your password"
                                            required
                                        >

                                    </div>


                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-login w-100"
                                    >
                                        Login
                                    </button>


                                </form>


                                <div class="text-center mt-4">

                                    <span class="text-muted">
                                        Don't have an account?
                                    </span>

                                    <a
                                        href="/register"
                                        class="text-decoration-none fw-semibold"
                                    >
                                        Create an account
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