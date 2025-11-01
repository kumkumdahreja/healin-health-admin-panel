<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heal In Health - Role Selection</title>
    <link
        rel="shortcut icon"
        href="../images/logo/favicon.png"
        type="image/x-icon" />
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* --- Custom Neumorphism Variables & Base Styles --- */
        :root {
            --neumo-bg: #e6e9f0;
            /* Subtle light blue/cool grey background (Blue) */
            --card-bg: #f9f9f9;
            /* Subtle off-white for cards/inputs (Cream) */
            --neumo-light-shadow: #ffffff;
            --neumo-dark-shadow: #c3c7cf;
            /* Softer shadow for sleek look */
            --main-dark-text: #252532;
            /* Specified text color */
            --primary-color: #4caf50;
            /* Subtle Green Accent */
            --secondary-color: #03a9f4;
            /* Used for Therapist/Back link hover */
        }

        body {
            background-color: var(--neumo-bg);
            font-family: 'Inter', sans-serif;
            color: var(--main-dark-text);
        }

        /* --- Neumorphic Card Styles (Sleeker) --- */
        .neumo-card {
            background-color: var(--card-bg);
            /* Use cream background */
            border-radius: 20px;
            /* Softer, more minimal 3D effect */
            box-shadow: 6px 6px 12px var(--neumo-dark-shadow),
                -6px -6px 12px var(--neumo-light-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 1px solid transparent;
        }

        .neumo-card:hover {
            /* Subtle lift */
            box-shadow: 3px 3px 8px var(--neumo-dark-shadow),
                -3px -3px 8px var(--neumo-light-shadow);
            transform: translateY(-1px);
        }

        .neumo-card:active {
            /* Quick press-in effect */
            box-shadow: inset 4px 4px 8px var(--neumo-dark-shadow),
                inset -4px -4px 8px var(--neumo-light-shadow);
            transform: scale(0.99);
        }

        /* --- Custom Animations (Staggered Entrance) --- */
        @keyframes staggerIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stagger-item {
            opacity: 0;
            /* Bouncy entrance effect */
            animation: staggerIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        /* Responsive layout for cards */
        #role-selection {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }

        .role-card-wrapper {
            width: calc(33.333% - 1.333rem);
            min-width: 180px;
        }

        @media (max-width: 768px) {
            .role-card-wrapper {
                width: calc(50% - 1rem);
            }
        }

        @media (max-width: 500px) {
            .role-card-wrapper {
                width: 90%;
            }
        }

        /* Style for the icon container to ensure proper sizing */
        .role-icon {
            object-fit: contain;
            /* Ensures the SVG/PNG scales correctly */
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">

    <div id="app-container" class="max-w-7xl w-full text-center">
        <!-- Logo & Title Section -->
        <header class="mb-16 mt-8">
            <!-- Logo Image Placeholder - "Heal In Health" text removed -->
            <div class="flex items-center justify-center mb-4 stagger-item" style="animation-delay: 0.1s;">
                <img src="../images/logo/logo.png"
                    alt="Heal In Health Logo"
                    class="w-36 h-26" />
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight stagger-item" style="color: var(--main-dark-text); animation-delay: 0.2s;">
                Select Your Role
            </h1>
            <p class="text-lg text-gray-600 mt-2 stagger-item" style="animation-delay: 0.3s;">
                Choose your role to proceed to the secure login gateway.
            </p>
        </header>

        <!-- STATE 1: ROLE SELECTION -->
        <div id="role-selection-section">
            <div id="role-selection" class="mx-auto">

                <!-- Role Card: Doctor (Animation delay: 0.4s) -->
                <div class="role-card-wrapper p-3 stagger-item" style="animation-delay: 0.4s;">
                    <!-- Placeholder image tag for Doctor Icon. Path: assets/icons/doctor-icon.svg -->
                    <a href="login/doctor-login.php" class="neumo-card p-6 flex flex-col items-center select-none" data-role="Doctor" onclick="selectRole(event)">
                        <img src="../images/icon/doctor.svg" alt="Doctor Icon" class="w-16 h-16 mb-4 role-icon" />
                        <span class="font-semibold text-lg">Doctor</span>
                    </a>
                </div>

                <!-- Role Card: Receptionist (Animation delay: 0.5s) -->
                <div class="role-card-wrapper p-3 stagger-item" style="animation-delay: 0.5s;">
                    <!-- Placeholder image tag for Receptionist Icon. Path: assets/icons/receptionist-icon.svg -->
                    <a href="login/receptionist-login.php" class="neumo-card p-6 flex flex-col items-center select-none" data-role="Receptionist" onclick="selectRole(event)">
                        <img src="../images/icon/receptionist.svg" alt="Receptionist Icon" class="w-16 h-16 mb-4 role-icon" />
                        <span class="font-semibold text-lg">Receptionist</span>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        /**
         * Navigates to the corresponding login page with a fade-out animation.
         * @param {Event} event The click event.
         */
        function selectRole(event) {
            // Get the target URL from the href of the clicked link (anchor tag)
            const targetUrl = event.currentTarget.getAttribute('href');

            // Prevent immediate navigation
            event.preventDefault();

            // Add a class to the entire container to fade out the page
            const appContainer = document.getElementById('app-container');
            appContainer.style.transition = 'opacity 0.3s ease-in';
            appContainer.style.opacity = '0';

            // Wait for the fade out to finish (300ms) before navigating
            setTimeout(() => {
                window.location.href = targetUrl;
            }, 300);
        }
    </script>
</body>

</html>