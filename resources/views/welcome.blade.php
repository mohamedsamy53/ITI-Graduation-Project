<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Jobify - Find Your Next Move</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
        
    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f7f9fc;
            color: #111827;
            font-family: Arial, sans-serif;
        }

        .home-navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e8ebf0;
            padding: 16px 0;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #2563eb;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand span {
            color: #111827;
        }

        .home-nav-link {
            color: #4b5563;
            text-decoration: none;
            font-weight: 500;
            margin-left: 28px;
            transition: 0.2s;
        }

        .home-nav-link:hover {
            color: #2563eb;
        }

        .hero-section {
            position: relative;
            overflow: hidden;
            padding: 90px 0 80px;
            background:
                radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.12), transparent 25%),
                radial-gradient(circle at 90% 80%, rgba(79, 70, 229, 0.10), transparent 25%),
                #f7f9fc;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 30px;
            background: #eef4ff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero-label-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2563eb;
        }

        .hero-title {
            font-size: clamp(45px, 6vw, 76px);
            line-height: 0.98;
            font-weight: 800;
            letter-spacing: -4px;
            max-width: 850px;
        }

        .hero-title span {
            color: #2563eb;
        }

        .hero-description {
            max-width: 650px;
            margin-top: 25px;
            color: #667085;
            font-size: 18px;
            line-height: 1.7;
        }

        .search-panel {
            background: white;
            border: 1px solid #e4e7ec;
            border-radius: 18px;
            padding: 10px;
            margin-top: 38px;
            max-width: 900px;
            box-shadow: 0 20px 50px rgba(16, 24, 40, 0.08);
        }

        .search-input {
            border: none;
            outline: none;
            width: 100%;
            padding: 15px;
            color: #111827;
        }

        .search-input:focus {
            box-shadow: none;
        }

        .search-divider {
            width: 1px;
            height: 35px;
            background: #e5e7eb;
        }

        .search-button {
            border: none;
            border-radius: 13px;
            padding: 14px 25px;
            background: #2563eb;
            color: white;
            font-weight: 700;
            transition: 0.2s;
        }

        .search-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .hero-decoration {
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(37, 99, 235, 0.10);
            border-radius: 50%;
            right: -100px;
            top: 70px;
        }

        .hero-decoration::before {
            content: "";
            position: absolute;
            width: 160px;
            height: 160px;
            border: 1px solid rgba(79, 70, 229, 0.10);
            border-radius: 50%;
            top: 60px;
            left: 60px;
        }

        .stats-section {
            padding: 0 0 70px;
        }

        .stats-box {
            background: white;
            border: 1px solid #e7eaf0;
            border-radius: 18px;
            padding: 25px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: #111827;
        }

        .stat-label {
            color: #667085;
            font-size: 14px;
            margin-top: 4px;
        }

        .section-label {
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title {
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .feature-card {
            background: white;
            border: 1px solid #e7eaf0;
            border-radius: 18px;
            padding: 30px;
            height: 100%;
            transition: 0.25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(16, 24, 40, 0.08);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #eef4ff;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .feature-card h4 {
            font-weight: 700;
        }

        .feature-card p {
            color: #667085;
            line-height: 1.7;
        }

        .jobs-section {
            padding: 90px 0;
        }

        .job-preview {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 25px;
            height: 100%;
            transition: 0.2s;
        }

        .job-preview:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(16, 24, 40, 0.08);
        }

        .job-company {
            color: #667085;
            font-size: 14px;
        }

        .job-preview h4 {
            font-weight: 750;
            margin-top: 8px;
        }

        .job-tag {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #f2f4f7;
            color: #475467;
            font-size: 12px;
            margin: 3px;
        }

        .cta-section {
            background: linear-gradient(135deg, #111827, #1e293b);
            color: white;
            border-radius: 24px;
            padding: 60px;
            margin-bottom: 70px;
            overflow: hidden;
            position: relative;
        }

        .cta-section h2 {
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .cta-section p {
            color: #cbd5e1;
            max-width: 600px;
            line-height: 1.7;
        }

        .cta-button {
            display: inline-block;
            margin-top: 20px;
            background: white;
            color: #111827;
            text-decoration: none;
            font-weight: 700;
            padding: 13px 22px;
            border-radius: 11px;
        }

        .home-footer {
            border-top: 1px solid #e5e7eb;
            padding: 30px 0;
            color: #667085;
            font-size: 14px;
        }

        .floating-ai {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            font-size: 25px;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.35);
            z-index: 999;
            transition: 0.2s;
        }

        .floating-ai:hover {
            transform: scale(1.08);
        }

        @media (max-width: 768px) {

            .hero-section {
                padding: 60px 0;
            }

            .hero-title {
                letter-spacing: -2px;
            }

            .search-divider {
                display: none;
            }

            .search-button {
                width: 100%;
                margin-top: 8px;
            }

            .cta-section {
                padding: 40px 25px;
            }

            .cta-section h2 {
                font-size: 32px;
            }

        }

    </style>

</head>


<body>


<!-- Navbar -->

<nav class="home-navbar">

    <div class="container d-flex align-items-center justify-content-between">

        <a
            href="/"
            class="brand"
        >
            Job<span>ify</span>
        </a>


        <div class="d-flex align-items-center">

            <a
                href="/jobs"
                class="home-nav-link d-none d-md-inline"
            >
                Jobs
            </a>


            @auth

                <a
                    href="/profile"
                    class="home-nav-link d-none d-md-inline"
                >
                    Profile
                </a>

            @else

                <a
                    href="/login"
                    class="btn btn-outline-primary btn-sm ms-3"
                >
                    Login
                </a>

                <a
                    href="/register"
                    class="btn btn-primary btn-sm ms-2"
                >
                    Get Started
                </a>

            @endauth

        </div>

    </div>

</nav>


<!-- Hero -->

<section class="hero-section">

    <div class="hero-decoration"></div>

    <div class="container">

        <div class="hero-content">

            <div class="hero-label">

                <span class="hero-label-dot"></span>

                Your career, your next move

            </div>


            <h1 class="hero-title">

                Find work that
                <span>moves you forward.</span>

            </h1>


            <p class="hero-description">

                Discover opportunities that match your skills,
                build your professional profile, and take the
                next step toward the career you want.

            </p>


            <div class="search-panel">

                <div class="row align-items-center g-2">

                    <div class="col-lg-5">

                        <input
                            type="text"
                            class="search-input"
                            placeholder="Job title or keyword"
                        >

                    </div>


                    <div class="col-lg-auto d-none d-lg-block">

                        <div class="search-divider"></div>

                    </div>


                    <div class="col-lg-4">

                        <input
                            type="text"
                            class="search-input"
                            placeholder="Location"
                        >

                    </div>


                    <div class="col-lg-3">

                        <button
                            type="button"
                            class="search-button w-100"
                        >
                            Search Jobs
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Stats -->

<section class="stats-section">

    <div class="container">

        <div class="row g-3">

            <div class="col-md-4">

                <div class="stats-box">

                    <div class="stat-number">
                        120+
                    </div>

                    <div class="stat-label">
                        Opportunities waiting for you
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="stats-box">

                    <div class="stat-number">
                        50+
                    </div>

                    <div class="stat-label">
                        Candidates building their careers
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="stats-box">

                    <div class="stat-number">
                        24/7
                    </div>

                    <div class="stat-label">
                        AI career assistance
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Features -->

<section class="container py-5">

    <div class="mb-5">

        <div class="section-label">
            Why Jobify?
        </div>

        <h2 class="section-title mt-2">
            Everything you need to move forward.
        </h2>

    </div>


    <div class="row g-4">


        <div class="col-md-4">

            <div class="feature-card">

                <div class="feature-icon">
                    🔎
                </div>

                <h4>
                    Discover Opportunities
                </h4>

                <p>
                    Explore job opportunities and find positions
                    that match your skills, interests, and goals.
                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="feature-card">

                <div class="feature-icon">
                    👤
                </div>

                <h4>
                    Build Your Profile
                </h4>

                <p>
                    Create a professional profile that helps
                    employers understand your experience and skills.
                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="feature-card">

                <div class="feature-icon">
                    🤖
                </div>

                <h4>
                    Get AI Assistance
                </h4>

                <p>
                    Ask questions about Jobify and get useful
                    guidance based on your role and the platform.
                </p>

            </div>

        </div>


    </div>

</section>


<!-- Jobs Preview -->

<section class="jobs-section">

    <div class="container">

        <div class="d-flex justify-content-between align-items-end mb-5">

            <div>

                <div class="section-label">
                    Opportunities
                </div>

                <h2 class="section-title mt-2 mb-0">
                    Ready for your next move?
                </h2>

            </div>


            <a
                href="/jobs"
                class="btn btn-outline-primary d-none d-md-inline-block"
            >
                Browse All Jobs
            </a>

        </div>


        <div class="row g-4">


            <div class="col-lg-4">

                <div class="job-preview">

                    <div class="job-company">
                        Technology
                    </div>

                    <h4>
                        PHP Laravel Developer
                    </h4>

                    <p class="job-company">
                        Remote · Full Time
                    </p>

                    <div class="mt-3">

                        <span class="job-tag">
                            PHP
                        </span>

                        <span class="job-tag">
                            Laravel
                        </span>

                        <span class="job-tag">
                            MySQL
                        </span>

                    </div>

                    <a
                        href="/jobs"
                        class="btn btn-primary btn-sm mt-4"
                    >
                        Explore Jobs
                    </a>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="job-preview">

                    <div class="job-company">
                        Design
                    </div>

                    <h4>
                        UI/UX Designer
                    </h4>

                    <p class="job-company">
                        Cairo · Full Time
                    </p>

                    <div class="mt-3">

                        <span class="job-tag">
                            Figma
                        </span>

                        <span class="job-tag">
                            UI Design
                        </span>

                        <span class="job-tag">
                            UX
                        </span>

                    </div>

                    <a
                        href="/jobs"
                        class="btn btn-primary btn-sm mt-4"
                    >
                        Explore Jobs
                    </a>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="job-preview">

                    <div class="job-company">
                        Marketing
                    </div>

                    <h4>
                        Digital Marketing Specialist
                    </h4>

                    <p class="job-company">
                        Hybrid · Full Time
                    </p>

                    <div class="mt-3">

                        <span class="job-tag">
                            SEO
                        </span>

                        <span class="job-tag">
                            Content
                        </span>

                        <span class="job-tag">
                            Analytics
                        </span>

                    </div>

                    <a
                        href="/jobs"
                        class="btn btn-primary btn-sm mt-4"
                    >
                        Explore Jobs
                    </a>

                </div>

            </div>


        </div>

    </div>

</section>


<!-- CTA -->

<section class="container">

    <div class="cta-section">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <div class="section-label text-info">
                    Ready?
                </div>

                <h2 class="mt-2">
                    Your next opportunity could be one search away.
                </h2>

                <p class="mt-3 mb-0">
                    Create your profile, explore available jobs,
                    and start building the career you want.
                </p>

            </div>


            <div class="col-lg-4 text-lg-end">

                <a
                    href="/jobs"
                    class="cta-button"
                >
                    Explore Jobs →
                </a>

            </div>

        </div>

    </div>

</section>


<!-- Footer -->

<footer class="home-footer">

    <div class="container">

        <div class="d-flex justify-content-between flex-wrap gap-3">

            <div>
                <strong class="text-dark">
                    Jobify
                </strong>

                <span class="ms-2">
                    Find. Connect. Grow.
                </span>
            </div>

            <div>
                © {{ date('Y') }} Jobify. All rights reserved.
            </div>

        </div>

    </div>

</footer>


<!-- AI Button -->

@auth

    <button
        class="floating-ai"
        type="button"
        title="Jobify AI Assistant"
    >
        🤖
    </button>

@endauth


</body>

</html>