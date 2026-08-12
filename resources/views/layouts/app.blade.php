<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>@yield('title', 'Jobify')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            background-color: #f6f8fb;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: -0.5px;
        }

        .navbar-brand:hover {
            color: #1d4ed8;
        }

        .nav-link {
            color: #374151;
            font-weight: 500;
            margin: 0 4px;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .navbar-toggler {
            border: none;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .user-name {
            color: #374151;
            font-weight: 600;
        }

        .role-badge {
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 20px;
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
            text-transform: capitalize;
        }

        .hero {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            border-radius: 20px;
            padding: 55px 40px;
            margin-top: 30px;
            margin-bottom: 35px;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
        }

        .job-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            transition: 0.2s;
        }

        .job-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .job-title {
            font-size: 21px;
            font-weight: bold;
            color: #111827;
        }

        .job-meta {
            color: #6b7280;
            font-size: 14px;
        }

        .skill-badge {
            background-color: #eff6ff;
            color: #2563eb;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 13px;
            display: inline-block;
            margin: 3px;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .page-container {
            padding-bottom: 80px;
        }

        .ai-button {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            font-size: 25px;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.35);
            z-index: 1000;
            transition: 0.2s;
        }

        .ai-button:hover {
            transform: scale(1.08);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.45);
        }

        .logout-button {
            border-radius: 9px;
            font-weight: 500;
        }

        @media (max-width: 991px) {

            .navbar-nav {
                padding-top: 15px;
            }

            .nav-link {
                padding: 10px 0;
            }

            .user-area {
                margin-top: 15px;
                padding-top: 15px;
                border-top: 1px solid #e5e7eb;
            }

        }
        .ai-chat-window {
    position: fixed;
    right: 25px;
    bottom: 100px;
    width: 360px;
    max-width: calc(100vw - 30px);
    height: 500px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(16, 24, 40, 0.18);
    z-index: 1100;
    display: none;
    overflow: hidden;
}

.ai-chat-window.active {
    display: flex;
    flex-direction: column;
}

.ai-chat-header {
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    color: white;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ai-chat-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ai-chat-icon {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.ai-chat-title {
    font-weight: 700;
    font-size: 16px;
}

.ai-chat-status {
    font-size: 11px;
    opacity: 0.8;
}

.ai-chat-close {
    border: none;
    background: transparent;
    color: white;
    font-size: 22px;
    cursor: pointer;
}

.ai-chat-body {
    flex: 1;
    padding: 18px;
    overflow-y: auto;
    background: #f8fafc;
}

.ai-message {
    max-width: 85%;
    padding: 11px 14px;
    border-radius: 15px;
    margin-bottom: 12px;
    font-size: 14px;
    line-height: 1.5;
}

.ai-message.bot {
    background: white;
    border: 1px solid #e5e7eb;
    color: #374151;
    border-bottom-left-radius: 5px;
}

.ai-message.user {
    margin-left: auto;
    background: #2563eb;
    color: white;
    border-bottom-right-radius: 5px;
}

.ai-chat-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 14px;
}

.ai-suggestion {
    border: 1px solid #dbe4ff;
    background: #eef4ff;
    color: #2563eb;
    border-radius: 20px;
    padding: 7px 11px;
    font-size: 12px;
    cursor: pointer;
}

.ai-suggestion:hover {
    background: #dbe8ff;
}

.ai-chat-input-area {
    padding: 12px;
    background: white;
    border-top: 1px solid #e5e7eb;
}

.ai-chat-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ai-chat-input {
    flex: 1;
    border: 1px solid #d1d5db;
    border-radius: 13px;
    padding: 11px 13px;
    outline: none;
    font-size: 14px;
}

.ai-chat-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
}

.ai-chat-send {
    width: 43px;
    height: 43px;
    border: none;
    border-radius: 12px;
    background: #2563eb;
    color: white;
    font-size: 18px;
    cursor: pointer;
}

.ai-chat-send:hover {
    background: #1d4ed8;
}

.ai-button {
    position: fixed;
    right: 25px;
    bottom: 25px;
    width: 62px;
    height: 62px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    color: white;
    font-size: 25px;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.35);
    z-index: 1200;
    cursor: pointer;
    transition: 0.2s ease;
}

.ai-button:hover {
    transform: scale(1.07);
}

@media (max-width: 576px) {

    .ai-chat-window {
        right: 15px;
        bottom: 90px;
        width: calc(100vw - 30px);
        height: 480px;
    }

    .ai-button {
        right: 15px;
        bottom: 15px;
    }

}

    </style>

</head>


<body>


<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">


        <a
            class="navbar-brand"
            href="/jobs"
        >
            Jobify
        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
            aria-controls="navbarContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse"
            id="navbarContent"
        >

            @auth

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">


                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/jobs"
                        >
                            Jobs
                        </a>

                    </li>


                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/profile"
                        >
                            Profile
                        </a>

                    </li>


                    @if (auth()->user()->role === 'candidate')

                        <li class="nav-item">

                            <a
                                class="nav-link"
                                href="/my-applications"
                            >
                                My Applications
                            </a>

                        </li>

                    @endif


                    @if (auth()->user()->role === 'admin')

                        <li class="nav-item">

                            <a
                                class="nav-link"
                                href="/admin/candidates"
                            >
                                Candidates
                            </a>

                        </li>


                        <li class="nav-item">

                            <a
                                class="nav-link"
                                href="/admin/applications"
                            >
                                Applications
                            </a>

                        </li>

                    @endif


                </ul>


                <div class="d-flex align-items-center gap-3 user-area">


                    <div class="text-end">

                        <div class="user-name">
                            {{ auth()->user()->name }}
                        </div>

                        <span class="role-badge">
                            {{ auth()->user()->role }}
                        </span>

                    </div>


                    <form
                        action="/logout"
                        method="POST"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-outline-danger btn-sm logout-button"
                        >
                            Logout
                        </button>

                    </form>


                </div>


            @else


                <div class="ms-auto">

                    <a
                        href="/login"
                        class="btn btn-outline-primary me-2"
                    >
                        Login
                    </a>


                    <a
                        href="/register"
                        class="btn btn-primary"
                    >
                        Register
                    </a>

                </div>


            @endauth

        </div>

    </div>

</nav>


<main class="container page-container">

    @yield('content')

</main>


@auth

    <button
        class="ai-button"
        id="aiChatButton"
        type="button"
        title="Jobify AI Assistant"
    >
        🤖
    </button>


    <div
        class="ai-chat-window"
        id="aiChatWindow"
    >

        <div class="ai-chat-header">

            <div class="ai-chat-brand">

                <div class="ai-chat-icon">
                    ✦
                </div>

                <div>

                    <div class="ai-chat-title">
                        Jobify AI
                    </div>

                    <div class="ai-chat-status">
                        Online · {{ auth()->user()->role }}
                    </div>

                </div>

            </div>


            <button
                class="ai-chat-close"
                id="aiChatClose"
                type="button"
            >
                ×
            </button>

        </div>


        <div
            class="ai-chat-body"
            id="aiChatBody"
        >

            <div class="ai-message bot">

                Hi {{ auth()->user()->name }} 👋

                <br>

                I'm Jobify AI. How can I help you today?

            </div>


            @if (auth()->user()->role === 'candidate')

                <div class="ai-message bot">

                    You can ask me about jobs, applications,
                    your profile, or how to use Jobify.

                </div>


                <div class="ai-chat-suggestions">

                    <button
                        class="ai-suggestion"
                        type="button"
                    >
                        Find jobs
                    </button>

                    <button
                        class="ai-suggestion"
                        type="button"
                    >
                        My applications
                    </button>

                    <button
                        class="ai-suggestion"
                        type="button"
                    >
                        My profile
                    </button>

                </div>

            @elseif (auth()->user()->role === 'admin')

                <div class="ai-message bot">

                    You can ask me about candidates,
                    applications, jobs, or managing Jobify.

                </div>


                <div class="ai-chat-suggestions">

                    <button
                        class="ai-suggestion"
                        type="button"
                    >
                        View candidates
                    </button>

                    <button
                        class="ai-suggestion"
                        type="button"
                    >
                        View applications
                    </button>

                    <button
                        class="ai-suggestion"
                        type="button"
                    >
                        Manage jobs
                    </button>

                </div>

            @endif

        </div>


        <div class="ai-chat-input-area">

            <form
                class="ai-chat-form"
                id="aiChatForm"
            >

                <input
                    type="text"
                    class="ai-chat-input"
                    id="aiChatInput"
                    placeholder="Ask Jobify AI..."
                    autocomplete="off"
                >

                <button
                    type="submit"
                    class="ai-chat-send"
                >
                    ➤
                </button>

            </form>

        </div>

    </div>

@endauth

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

<script>

    const aiChatButton = document.getElementById('aiChatButton');
    const aiChatWindow = document.getElementById('aiChatWindow');
    const aiChatClose = document.getElementById('aiChatClose');
    const aiChatForm = document.getElementById('aiChatForm');
    const aiChatInput = document.getElementById('aiChatInput');
    const aiChatBody = document.getElementById('aiChatBody');


    if (aiChatButton) {

        aiChatButton.addEventListener('click', function () {

            aiChatWindow.classList.toggle('active');

            if (aiChatWindow.classList.contains('active')) {
                aiChatInput.focus();
            }

        });

    }


    if (aiChatClose) {

        aiChatClose.addEventListener('click', function () {

            aiChatWindow.classList.remove('active');

        });

    }


    if (aiChatForm) {

        aiChatForm.addEventListener('submit', function (event) {

            event.preventDefault();

            const message = aiChatInput.value.trim();

            if (message === '') {
                return;
            }


            const userMessage = document.createElement('div');

            userMessage.className = 'ai-message user';

            userMessage.textContent = message;

            aiChatBody.appendChild(userMessage);


            aiChatInput.value = '';

            aiChatBody.scrollTop = aiChatBody.scrollHeight;


            fetch('/chatbot', {

    method: 'POST',

    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
    },

    body: JSON.stringify({
        message: message
    })

})
.then(response => response.json())
.then(data => {

    const botMessage = document.createElement('div');

    botMessage.className = 'ai-message bot';

    botMessage.textContent =
        data.message || 'Sorry, I could not generate a response.';

    aiChatBody.appendChild(botMessage);

    aiChatBody.scrollTop = aiChatBody.scrollHeight;

})
.catch(error => {

    const botMessage = document.createElement('div');

    botMessage.className = 'ai-message bot';

    botMessage.textContent =
        'Sorry, something went wrong while connecting to Jobify AI.';

    aiChatBody.appendChild(botMessage);

    aiChatBody.scrollTop = aiChatBody.scrollHeight;

}); 
        });

    }


    document.querySelectorAll('.ai-suggestion').forEach(function (button) {

        button.addEventListener('click', function () {

            aiChatInput.value = this.textContent.trim();

            aiChatForm.dispatchEvent(new Event('submit'));

        });

    });

</script>



</body>

</html>