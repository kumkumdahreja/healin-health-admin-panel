<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login - Heal In Health</title>
    <link
        rel="shortcut icon"
        href="../../images/logo/favicon.png"
        type="image/x-icon" />
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* --- Custom Neumorphism Variables & Base Styles --- */
        :root {
            --neumo-bg: #e6e9f0;
            --card-bg: #f9f9f9;
            --neumo-light-shadow: #ffffff;
            --neumo-dark-shadow: #c3c7cf;
            --main-dark-text: #252532;
            --primary-color: #e91e63;
            --secondary-color: #03a9f4;
        }

        body {
            background-color: var(--neumo-bg);
            font-family: 'Inter', sans-serif;
            color: var(--main-dark-text);
        }

        /* --- Login Card Styles --- */
        .neumo-card,
        .neumo-input {
            background-color: var(--card-bg);
            border-radius: 20px;
        }

        .neumo-card {
            box-shadow: 6px 6px 12px var(--neumo-dark-shadow),
                -6px -6px 12px var(--neumo-light-shadow);
        }

        .neumo-input {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            width: 100%;
            box-shadow: inset 3px 3px 6px var(--neumo-dark-shadow),
                inset -3px -3px 6px var(--neumo-light-shadow);
            transition: box-shadow 0.2s;
        }

        .neumo-input:focus {
            outline: none;
            box-shadow: inset 2px 2px 4px var(--neumo-dark-shadow),
                inset -2px -2px 4px var(--neumo-light-shadow);
        }

        .neumo-button {
            background-color: var(--primary-color);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 3px 3px 6px #7c1236, -3px -3px 6px #f7689c;
            transition: all 0.2s ease;
        }

        .neumo-button:hover {
            box-shadow: 2px 2px 4px #7c1236, -2px -2px 4px #f7689c;
        }

        .neumo-button:active {
            box-shadow: inset 2px 2px 4px #7c1236, inset -2px -2px 4px #f7689c;
            transform: scale(0.99);
        }

        /* Entrance animation for the login card */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #login-card {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">
    <div id="app-container" class="max-w-7xl w-full flex items-center justify-center">
        <div id="login-card" class="neumo-card p-8 w-full max-w-md">
            <!-- Role Icon: Placeholder image tag for Doctor Icon. Path: assets/icons/doctor-icon.svg -->
            <div class="flex items-center justify-center mb-6">
                <img src="../../images/icon/doctor.svg"
                    alt="Doctor Icon"
                    class="w-16 h-16 bg-gray-200 rounded-lg"
                    style="object-fit: contain; border: 2px solid var(--primary-color);" />
            </div>

            <h2 class="text-3xl font-bold mb-8 text-center" style="color: var(--main-dark-text);">
                Doctor Login
            </h2>

            <form id="login-form" method="POST" action="../dashboard/doctor-dashboard.php">
                <div class="mb-6">
                    <input type="text" id="user-id" name="user_id" class="neumo-input" placeholder="Doctor ID / Email" required>
                </div>
                <div class="mb-6">
                    <input type="password" id="password" name="password" class="neumo-input" placeholder="Password" required>
                </div>
                <button type="submit" class="neumo-button w-full text-lg">
                    Secure Login
                </button>
                <!-- Message Box (shows login status) -->
                <p id="message-box" class="mt-4 text-center text-sm font-medium h-5 transition-opacity duration-300"></p>
            </form>

            <div class="text-center mt-8">
                <a href="../index.php" class="text-sm font-medium transition-colors text-gray-600 hover:text-secondary-color">
                    &larr; Change Role
                </a>
            </div>
        </div>
    </div>

    <script>
        const messageBox = document.getElementById('message-box');
        const ROLE_NAME = "Doctor";

        // Define valid credentials
        const DOCTOR_CREDENTIALS = [{
                id: 'drkavya',
                pass: '67890'
            },
            {
                id: 'drsakshi',
                pass: '24680'
            }
        ];

        /**
         * Handles the login process by checking against the defined doctor credentials.
         */
        function handleLogin(e) {
            e.preventDefault();

            // Convert userId to lowercase for case-insensitive ID check
            const userId = document.getElementById('user-id').value.toLowerCase();
            const password = document.getElementById('password').value;
            const loginButton = e.target.querySelector('button[type="submit"]');

            messageBox.classList.remove('text-red-500', 'text-green-500');
            messageBox.textContent = "Authenticating...";
            loginButton.disabled = true;

            // Simulated login delay
            setTimeout(() => {
                loginButton.disabled = false;

                // Check if entered credentials match any doctor in the list
                const foundDoctor = DOCTOR_CREDENTIALS.find(doc =>
                    doc.id === userId && doc.pass === password
                );

                const isSuccess = !!foundDoctor;

                if (isSuccess) {
                    messageBox.classList.add('text-green-500');
                    messageBox.textContent = `Login successful! Redirecting to ${ROLE_NAME} Dashboard...`;

                    // Submit the form after a delay
                    setTimeout(() => {
                        e.target.submit();
                    }, 1500);

                } else {
                    messageBox.classList.add('text-red-500');
                    messageBox.textContent = "Invalid Credentials. Please check your ID and Password.";
                }
            }, 1500);
        }

        // Add event listener to form
        document.getElementById('login-form').addEventListener('submit', handleLogin);
    </script>
</body>

</html>