<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard - Heal In Health</title>
    <link rel="shortcut icon" href="../../images/logo/favicon.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        /* All your existing CSS styles remain the same */
        :root {
            --primary-accent: #004d77;
            --sidebar-bg: #f8f9fa;
            --main-bg: #f4f6f9;
            --dark-text: #212529;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 5px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: var(--dark-text);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        #sidebar {
            width: 256px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 20;
            display: flex;
            flex-direction: column;
        }

        #main-content {
            margin-left: 256px;
            width: calc(100% - 256px);
            background-color: var(--main-bg);
            min-height: 100vh;
            position: relative;
            z-index: 10;
        }

        .sleek-card {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .nav-link {
            color: var(--dark-text);
            transition: all 0.2s;
            padding: 0.6rem 1.25rem;
            display: flex;
            align-items: center;
            border-radius: 0.5rem;
            margin: 0.25rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .nav-link.active {
            background-color: var(--primary-accent);
            color: white;
            font-weight: 600;
        }

        .nav-link:hover:not(.active) {
            background-color: rgba(0, 77, 119, 0.08);
            color: var(--primary-accent);
        }

        .action-card {
            transition: all 0.4s ease;
            font-weight: 600;
            padding: 2rem 1.5rem;
            border-radius: 1.25rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #004d77, #3498db);
        }

        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
        }

        .action-card i {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #004d77, #3498db);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 1.25rem;
            width: 90%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            transform: translateY(20px);
            transition: transform 0.3s ease;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .progress-bar {
            height: 10px;
            background-color: #e9ecef;
            border-radius: 5px;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background: linear-gradient(90deg, #004d77, #3498db);
            transition: width 0.3s ease;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .step {
            text-align: center;
            flex: 1;
            position: relative;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .step.active .step-number {
            background: linear-gradient(135deg, #004d77, #3498db);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 77, 119, 0.3);
        }

        .step.completed .step-number {
            background-color: #28a745;
            color: white;
        }

        .step-line {
            position: absolute;
            top: 18px;
            left: 50%;
            width: 100%;
            height: 2px;
            background-color: #e9ecef;
            z-index: -1;
        }

        .patient-id-generator {
            background: linear-gradient(135deg, #004d77, #3498db);
            color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .search-results {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            margin-top: 1rem;
            display: none;
        }

        .patient-result {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .patient-result:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        .patient-result:last-child {
            border-bottom: none;
        }

        .membership-number {
            display: none;
        }

        .membership-number.active {
            display: block;
        }

        .form-section {
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            background-color: #f8f9fa;
        }

        .form-section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary-accent);
            border-bottom: 2px solid var(--primary-accent);
            padding-bottom: 0.5rem;
        }

        .payment-details {
            display: none;
            margin-top: 1rem;
            padding: 1.5rem;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            background-color: #f8f9fa;
            border-left: 4px solid var(--primary-accent);
        }

        .payment-details.active {
            display: block;
            animation: slideDown 0.3s ease-out;
        }

        .payment-details h5 {
            color: var(--primary-accent);
            border-bottom: 2px solid var(--primary-accent);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .membership-card {
            background: linear-gradient(135deg, #004d77, #3498db);
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .membership-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(50px, -50px);
        }

        .membership-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .membership-card p {
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .membership-benefits {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-top: 1rem;
            background-color: #f8f9fa;
        }

        .benefit-item {
            padding: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .benefit-item:last-child {
            border-bottom: none;
        }

        .file-upload-area {
            transition: all 0.3s ease;
        }

        .file-upload-area:hover {
            border-color: var(--primary-accent);
            background-color: #f0f8ff;
        }

        .file-upload-area.dragover {
            border-color: var(--primary-accent);
            background-color: #e6f3ff;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1023px) {
            #sidebar {
                width: 100%;
                height: auto;
                position: sticky;
                top: 0;
                flex-direction: column;
                z-index: 50;
                border-right: none;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }

            .logo-area {
                display: none;
            }

            #sidebar nav {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: flex-start;
                padding: 0.5rem 1rem;
                overflow-y: visible;
            }

            .nav-link {
                margin: 0.25rem;
                padding: 0.5rem 0.75rem;
            }

            .nav-link-text span:first-child {
                display: none;
            }

            #main-content {
                margin-left: 0;
                width: 100%;
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, #004d77, #3498db);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 77, 119, 0.3);
        }

        .btn-secondary {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background-color: #e9ecef;
        }

        .vitals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .vital-item {
            padding: 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 0.5rem;
            background-color: white;
        }

        .options-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .option-card {
            flex: 1;
            min-width: 150px;
            padding: 1rem;
            border: 2px solid #ddd;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .option-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .option-card.selected {
            border-color: var(--primary-accent);
            background-color: rgba(0, 77, 119, 0.1);
        }

        .service-option {
            padding: 0.75rem;
            border: 1px solid #e0e0e0;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .service-option:hover {
            background-color: #f8f9fa;
        }

        .service-option.selected {
            border-color: var(--primary-accent);
            background-color: rgba(0, 77, 119, 0.1);
        }

        /* New styles for receipt section */
        .receipt-service-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 0.5rem;
            align-items: center;
            padding: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .receipt-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 0.5rem;
            align-items: center;
            padding: 0.75rem;
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .receipt-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 2px solid #dee2e6;
        }

        .payment-modes {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .payment-mode {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-mode.selected {
            border-color: var(--primary-accent);
            background-color: rgba(0, 77, 119, 0.1);
        }

        .receipt-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e9ecef;
        }

        .receipt-patient-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .receipt-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-accent);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .payment-mode-option {
            border: 2px solid #e9ecef;
            border-radius: 0.5rem;
            padding: 0.75rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-mode-option.selected {
            border-color: var(--primary-accent);
            background-color: rgba(0, 77, 119, 0.1);
        }

        .step-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div id="sidebar">
        <!-- Logo Area -->
        <div class="logo-area p-4 border-b border-gray-200 flex justify-center items-center h-20">
            <img src="../../images/logo/logo.png" onerror="this.onerror=null; this.src='../../images/logo/logo.png';" alt="Clinic Logo" style="width: 56px; height: 46px;">
        </div>

        <!-- Navigation Links -->
        <nav class="mt-0 lg:mt-4 flex-grow">
            <a href="#dashboard" class="nav-link active" data-target="dashboard-main">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-tachometer-alt"></i></span>
                    Dashboard
                </span>
            </a>
            <a href="#add-patient" class="nav-link" onclick="openAddPatientModal()">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-user-plus"></i></span>
                    Add New Patient
                </span>
            </a>
            <a href="#search-patient" class="nav-link" onclick="openSearchPatientModal()">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-search"></i></span>
                    Search Patient
                </span>
            </a>
            <a href="#schedule-consultation" class="nav-link" onclick="openScheduleAppointmentModal()">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-calendar-check"></i></span>
                    Schedule Consultation
                </span>
            </a>
            <a href="#schedule-therapy" class="nav-link" onclick="openScheduleAppointmentModal('therapy')">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-spa"></i></span>
                    Schedule Therapy
                </span>
            </a>
            <!-- Create Receipt Option -->
            <a href="#create-receipt" class="nav-link" onclick="openCreateReceiptModal()">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-receipt"></i></span>
                    Create Receipt
                </span>
            </a>
            <!-- Create Membership Option -->
            <a href="#create-membership" class="nav-link" onclick="openCreateMembershipModal()">
                <span class="nav-link-text">
                    <span class="mr-3 text-xl"><i class="fas fa-id-card"></i></span>
                    Create Membership
                </span>
            </a>
        </nav>

        <!-- Logout Option -->
        <div class="logout-area p-4 border-t border-gray-200 mt-auto">
            <a href="../index.php" class="nav-link justify-center text-center bg-white hover:bg-red-50 transition duration-200" style="color: #D32F2F; margin: 0; padding: 0.75rem 1rem; border: 1px solid #e9ecef;">
                <span class="mr-2 text-xl lg:inline hidden"><i class="fas fa-sign-out-alt"></i></span>
                Sign Out
            </a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div id="main-content">
        <!-- Dashboard View -->
        <div id="dashboard-main" class="content-section p-4 sm:p-6 lg:p-8 active">
            <header class="pb-6 mb-8 border-b border-gray-200">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Receptionist Dashboard</h2>
                <p class="text-gray-500 mt-1">Welcome! Manage patient registrations, appointments, and billing from here.</p>
            </header>

            <!-- Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="action-card sleek-card" onclick="openAddPatientModal()">
                    <i class="fas fa-user-plus"></i>
                    <h3 class="text-xl font-semibold mb-2">Add New Patient</h3>
                    <p class="text-gray-600">Register a new patient with comprehensive details</p>
                    <div class="mt-4 text-sm text-blue-600 font-medium">
                        <i class="fas fa-arrow-right mr-1"></i> Get Started
                    </div>
                </div>

                <div class="action-card sleek-card" onclick="openSearchPatientModal()">
                    <i class="fas fa-search"></i>
                    <h3 class="text-xl font-semibold mb-2">Search Patient</h3>
                    <p class="text-gray-600">Find patient records by ID or name</p>
                    <div class="mt-4 text-sm text-green-600 font-medium">
                        <i class="fas fa-arrow-right mr-1"></i> Search Now
                    </div>
                </div>

                <div class="action-card sleek-card" onclick="openCreateMembershipModal()">
                    <i class="fas fa-id-card"></i>
                    <h3 class="text-xl font-semibold mb-2">Create Membership</h3>
                    <p class="text-gray-600">Generate wellness membership cards</p>
                    <div class="mt-4 text-sm text-amber-600 font-medium">
                        <i class="fas fa-arrow-right mr-1"></i> Create Now
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Patient Modal -->
    <div id="add-patient-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Add New Patient</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeAddPatientModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- Progress Bar -->
                <div class="progress-bar">
                    <div class="progress" id="form-progress" style="width: 14.28%"></div>
                </div>

                <!-- Step Indicators -->
                <div class="step-indicator">
                    <div class="step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-name text-sm">Basic Info</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-name text-sm">Vitals</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-name text-sm">Context</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-name text-sm">Diagnostics</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step" data-step="5">
                        <div class="step-number">5</div>
                        <div class="step-name text-sm">Psychosocial</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step" data-step="6">
                        <div class="step-number">6</div>
                        <div class="step-name text-sm">Appointment</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step" data-step="7">
                        <div class="step-number">7</div>
                        <div class="step-name text-sm">Receipt</div>
                    </div>
                </div>

                <!-- Multi-Step Form -->
                <form id="patient-registration-form">
                    <!-- Step 1: Basic Information -->
                    <div class="form-step active" id="step-1">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Step 1: Basic Patient Information</h3>

                        <!-- Patient ID Generator -->
                        <div class="patient-id-generator">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h4 class="font-bold text-lg">Patient ID</h4>
                                    <p class="text-blue-100">Auto-generated unique identifier</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold" id="patient-id-display">PT-2023-001</div>
                                    <button type="button" class="text-sm bg-white text-blue-700 px-3 py-1 rounded mt-2 hover:bg-blue-50" onclick="generatePatientId()">
                                        <i class="fas fa-sync-alt mr-1"></i> Generate New ID
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="patient-name" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Age *</label>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" required min="1" max="120">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Current Date *</label>
                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required id="current-date">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Current Time *</label>
                                <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required id="current-time">
                            </div>
                        </div>

                        <div class="step-navigation">
                            <div></div> <!-- Empty div for spacing -->
                            <div class="flex space-x-3">
                                <button type="button" class="btn-primary" onclick="submitStep(1)">
                                    <i class="fas fa-arrow-right mr-2"></i> Submit & Next
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Patient Vitals -->
                    <div class="form-step" id="step-2">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Step 2: Patient Vitals Assessment</h3>

                        <div class="form-section">
                            <div class="form-section-title">Anthropometric Measurements</div>
                            <div class="vitals-grid">
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Height (cm)</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter height">
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Weight (kg)</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter weight">
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">BMI</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Auto-calculated" readonly>
                                </div>
                            </div>
                            <button type="button" class="btn-secondary mt-2">
                                <i class="fas fa-calculator mr-2"></i> Calculate BMI
                            </button>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Cardiovascular Metrics</div>
                            <div class="vitals-grid">
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Blood Pressure</label>
                                    <div class="flex space-x-2">
                                        <input type="number" class="w-1/2 p-2 border border-gray-300 rounded-lg" placeholder="Systolic">
                                        <span class="self-center">/</span>
                                        <input type="number" class="w-1/2 p-2 border border-gray-300 rounded-lg" placeholder="Diastolic">
                                    </div>
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Heart Rate (bpm)</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter heart rate">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Metabolic & Respiratory</div>
                            <div class="vitals-grid">
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Blood Glucose (mg/dL)</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter glucose level">
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Oxygen Saturation (%)</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter SpO2">
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Respiratory Rate</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter respiratory rate">
                                </div>
                            </div>
                        </div>

                        <div class="step-navigation">
                            <button type="button" class="btn-secondary" onclick="prevStep(2)">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-3">
                                <button type="button" class="btn-secondary" onclick="skipStep(2)">
                                    <i class="fas fa-forward mr-2"></i> Skip for Now
                                </button>
                                <button type="button" class="btn-primary" onclick="submitStep(2)">
                                    <i class="fas fa-arrow-right mr-2"></i> Submit & Next
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Patient Context Assessment -->
                    <div class="form-step" id="step-3">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Step 3: Patient Context Assessment</h3>

                        <div class="form-section">
                            <div class="form-section-title">Age Group</div>
                            <div class="options-group" id="age-group">
                                <div class="option-card" data-value="Pediatric/Adolescent (< 18 years)">
                                    <div class="option-title">Pediatric/Adolescent</div>
                                    <div class="option-desc">&lt; 18 years</div>
                                </div>
                                <div class="option-card" data-value="Young Adult (18-25 years)">
                                    <div class="option-title">Young Adult</div>
                                    <div class="option-desc">18-25 years</div>
                                </div>
                                <div class="option-card" data-value="Adult (25-45 years)">
                                    <div class="option-title">Adult</div>
                                    <div class="option-desc">25-45 years</div>
                                </div>
                                <div class="option-card" data-value="Middle-Aged (45-65 years)">
                                    <div class="option-title">Middle-Aged</div>
                                    <div class="option-desc">45-65 years</div>
                                </div>
                                <div class="option-card" data-value="Elderly (> 65 years)">
                                    <div class="option-title">Elderly</div>
                                    <div class="option-desc">&gt; 65 years</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">BMI Categories</div>
                            <div class="options-group" id="bmi-category">
                                <div class="option-card" data-value="Underweight (< 18.5)">
                                    <div class="option-title">Underweight</div>
                                    <div class="option-desc">BMI &lt; 18.5</div>
                                </div>
                                <div class="option-card" data-value="Normal (18.5-24.9)">
                                    <div class="option-title">Normal</div>
                                    <div class="option-desc">BMI 18.5-24.9</div>
                                </div>
                                <div class="option-card" data-value="Overweight (25.0-29.9)">
                                    <div class="option-title">Overweight</div>
                                    <div class="option-desc">BMI 25.0-29.9</div>
                                </div>
                                <div class="option-card" data-value="Obese Class I (30.0-34.9)">
                                    <div class="option-title">Obese Class I</div>
                                    <div class="option-desc">BMI 30.0-34.9</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Contraindication Assessment</div>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <input type="checkbox" id="contra1" class="mr-2">
                                    <label for="contra1">Recent surgery (< 4 weeks)</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="contra2" class="mr-2">
                                    <label for="contra2">Acute infection, fever</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="contra3" class="mr-2">
                                    <label for="contra3">Uncontrolled hypertension (BP > 180/110)</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="contra4" class="mr-2">
                                    <label for="contra4">Recent MI/stroke (< 3 months)</label>
                                </div>
                            </div>
                        </div>

                        <div class="step-navigation">
                            <button type="button" class="btn-secondary" onclick="prevStep(3)">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-3">
                                <button type="button" class="btn-secondary" onclick="skipStep(3)">
                                    <i class="fas fa-forward mr-2"></i> Skip for Now
                                </button>
                                <button type="button" class="btn-primary" onclick="submitStep(3)">
                                    <i class="fas fa-arrow-right mr-2"></i> Submit & Next
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Advanced Diagnostic Parameters -->
                    <div class="form-step" id="step-4">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Step 4: Advanced Diagnostic Parameters</h3>

                        <div class="form-section">
                            <div class="form-section-title">HRV (Heart Rate Variability)</div>
                            <div class="vitals-grid">
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">SDNN (ms)</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">RMSSD (ms)</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                                <div class="vital-item">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">LF/HF Ratio</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">GSR (Galvanic Skin Response)</div>
                            <div class="options-group" id="gsr-assessment">
                                <div class="option-card" data-value="High">
                                    <div class="option-title">High Stress</div>
                                    <div class="option-desc">Elevated stress response</div>
                                </div>
                                <div class="option-card" data-value="Moderate">
                                    <div class="option-title">Moderate Stress</div>
                                    <div class="option-desc">Moderate stress levels</div>
                                </div>
                                <div class="option-card" data-value="Low">
                                    <div class="option-title">Low Stress</div>
                                    <div class="option-desc">Low stress response</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Laboratory Ranges</div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fasting Glucose (mg/dL)</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">HbA1c (%)</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Cholesterol (mg/dL)</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Triglycerides (mg/dL)</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter value">
                                </div>
                            </div>
                        </div>

                        <div class="step-navigation">
                            <button type="button" class="btn-secondary" onclick="prevStep(4)">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-3">
                                <button type="button" class="btn-secondary" onclick="skipStep(4)">
                                    <i class="fas fa-forward mr-2"></i> Skip for Now
                                </button>
                                <button type="button" class="btn-primary" onclick="submitStep(4)">
                                    <i class="fas fa-arrow-right mr-2"></i> Submit & Next
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 5: Functional & Psychosocial Factors -->
                    <div class="form-step" id="step-5">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Step 5: Functional & Psychosocial Factors</h3>

                        <div class="form-section">
                            <div class="form-section-title">Functional Status</div>
                            <div class="options-group" id="activity-level">
                                <div class="option-card" data-value="Sedentary">
                                    <div class="option-title">Sedentary</div>
                                    <div class="option-desc">Little to no exercise</div>
                                </div>
                                <div class="option-card" data-value="Light">
                                    <div class="option-title">Light</div>
                                    <div class="option-desc">Light exercise 1-3 days/week</div>
                                </div>
                                <div class="option-card" data-value="Moderate">
                                    <div class="option-title">Moderate</div>
                                    <div class="option-desc">Moderate exercise 3-5 days/week</div>
                                </div>
                                <div class="option-card" data-value="Active">
                                    <div class="option-title">Active</div>
                                    <div class="option-desc">Intense exercise 3-5 days/week</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Lifestyle Factors</div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Diet Pattern</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg">
                                        <option value="">Select</option>
                                        <option value="Vegetarian">Vegetarian</option>
                                        <option value="Non-vegetarian">Non-vegetarian</option>
                                        <option value="Vegan">Vegan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Sleep Hours per Night</label>
                                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" min="0" max="24" step="0.5" placeholder="Average hours">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Smoking Status</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg">
                                        <option value="">Select</option>
                                        <option value="Never">Never Smoked</option>
                                        <option value="Former">Former Smoker</option>
                                        <option value="Current">Current Smoker</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alcohol Status</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg">
                                        <option value="">Select</option>
                                        <option value="Never">Never</option>
                                        <option value="Occasional">Occasional</option>
                                        <option value="Regular">Regular</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Social Support</div>
                            <div class="options-group" id="social-support">
                                <div class="option-card" data-value="High">
                                    <div class="option-title">High Support</div>
                                    <div class="option-desc">Strong family/friend network</div>
                                </div>
                                <div class="option-card" data-value="Moderate">
                                    <div class="option-title">Moderate Support</div>
                                    <div class="option-desc">Some support, occasional isolation</div>
                                </div>
                                <div class="option-card" data-value="Low">
                                    <div class="option-title">Low Support</div>
                                    <div class="option-desc">Limited support, socially isolated</div>
                                </div>
                            </div>
                        </div>

                        <div class="step-navigation">
                            <button type="button" class="btn-secondary" onclick="prevStep(5)">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-3">
                                <button type="button" class="btn-secondary" onclick="skipStep(5)">
                                    <i class="fas fa-forward mr-2"></i> Skip for Now
                                </button>
                                <button type="button" class="btn-primary" onclick="submitStep(5)">
                                    <i class="fas fa-arrow-right mr-2"></i> Submit & Next
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 6: Schedule Consultation Appointment -->
                    <div class="form-step" id="step-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Step 6: Schedule Consultation Appointment</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor/Therapist *</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    <option value="">Select</option>
                                    <option value="dr_sakshi">Dr. Sakshi</option>
                                    <option value="dr_kavya">Dr. Kavya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Time Slot *</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    <option value="">Select Time</option>
                                    <option value="09:00">09:00 AM</option>
                                    <option value="09:30">09:30 AM</option>
                                    <option value="10:00">10:00 AM</option>
                                    <option value="10:30">10:30 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="11:30">11:30 AM</option>
                                    <option value="14:00">02:00 PM</option>
                                    <option value="14:30">02:30 PM</option>
                                    <option value="15:00">03:00 PM</option>
                                    <option value="15:30">03:30 PM</option>
                                    <option value="16:00">04:00 PM</option>
                                    <option value="16:30">04:30 PM</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Date *</label>
                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Number</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" readonly value="APT-2023-001">
                            </div>
                        </div>

                        <div class="step-navigation">
                            <button type="button" class="btn-secondary" onclick="prevStep(6)">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-3">
                                <button type="button" class="btn-secondary" onclick="skipStep(6)">
                                    <i class="fas fa-forward mr-2"></i> Skip for Now
                                </button>
                                <button type="button" class="btn-primary" onclick="submitStep(6)">
                                    <i class="fas fa-arrow-right mr-2"></i> Submit & Next
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 7: Generate Receipt -->
                    <div class="form-step" id="step-7">
                        <h3 class="receipt-title">Create Receipt</h3>

                        <!-- Patient Information Section -->
                        <div class="sleek-card p-6 mb-6">
                            <h4 class="text-lg font-semibold mb-4">Patient Information</h4>
                            <div class="receipt-patient-info">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg bg-gray-50" id="receipt-patient-name" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient ID</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg bg-gray-50" id="receipt-patient-id" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="receipt-patient-phone" placeholder="Enter phone number">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg" id="receipt-payment-status">
                                        <option value="pending">Pending</option>
                                        <option value="paid">Paid</option>
                                        <option value="partial">Partial</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Services Section -->
                        <div class="sleek-card p-6 mb-6">
                            <h4 class="text-lg font-semibold mb-4">Services</h4>

                            <!-- Services Header -->
                            <div class="receipt-header">
                                <div>SERVICE</div>
                                <div>AMOUNT</div>
                                <div>DISCOUNT</div>
                                <div>TOTAL</div>
                                <div>ACTION</div>
                            </div>

                            <!-- Services Container -->
                            <div id="receipt-services-container">
                                <div class="receipt-service-row">
                                    <div>
                                        <select class="w-full p-2 border border-gray-300 rounded-lg receipt-service-select" onchange="updateReceiptServiceAmount(this)">
                                            <option value="">Select Service</option>
                                            <!-- Services will be populated by JavaScript -->
                                        </select>
                                    </div>
                                    <div>
                                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-amount" placeholder="Amount" onchange="updateReceiptServiceTotal(this)">
                                    </div>
                                    <div>
                                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-discount" placeholder="Discount" min="0" onchange="updateReceiptServiceTotal(this)">
                                    </div>
                                    <div>
                                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-total" placeholder="Total" readonly>
                                    </div>
                                    <div>
                                        <button type="button" class="text-red-500 hover:text-red-700" onclick="removeReceiptServiceRow(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn-secondary mt-4" onclick="addReceiptServiceRow()">
                                <i class="fas fa-plus mr-2"></i> Add Another Service
                            </button>
                        </div>

                        <!-- Payment & Summary Section -->
                        <div class="sleek-card p-6 mb-6">
                            <div class="receipt-summary">
                                <!-- Payment Details -->
                                <div>
                                    <h4 class="text-lg font-semibold mb-4">Payment Details</h4>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Mode</label>
                                        <div class="payment-modes">
                                            <div class="payment-mode-option" data-mode="cash" onclick="selectReceiptPaymentMode(this)">
                                                <i class="fas fa-money-bill-wave text-xl mb-2"></i>
                                                <div>Cash</div>
                                            </div>
                                            <div class="payment-mode-option" data-mode="card" onclick="selectReceiptPaymentMode(this)">
                                                <i class="fas fa-credit-card text-xl mb-2"></i>
                                                <div>Card</div>
                                            </div>
                                            <div class="payment-mode-option" data-mode="upi" onclick="selectReceiptPaymentMode(this)">
                                                <i class="fas fa-mobile-alt text-xl mb-2"></i>
                                                <div>UPI</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Card Payment Details -->
                                    <div class="payment-details" id="card-payment-details">
                                        <h5 class="font-semibold mb-3">Card Payment Details</h5>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Type *</label>
                                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                                    <option value="">Select Card Type</option>
                                                    <option value="visa">Visa</option>
                                                    <option value="mastercard">MasterCard</option>
                                                    <option value="amex">American Express</option>
                                                    <option value="rupay">RuPay</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Number *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter 16-digit card number" maxlength="16" required>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date *</label>
                                                <input type="month" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">CVV *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="CVV" maxlength="4" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Holder Name *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Name as on card" required>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter transaction ID" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter bank name" required>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Authorization Code</label>
                                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter authorization code (if any)">
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Date & Time *</label>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                                <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                            </div>
                                        </div>
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" id="save-card-consent" class="mr-2">
                                            <label for="save-card-consent" class="text-sm text-gray-700">I consent to save card details for future transactions</label>
                                        </div>
                                    </div>

                                    <!-- UPI Payment Details -->
                                    <div class="payment-details" id="upi-payment-details">
                                        <h5 class="font-semibold mb-3">UPI Payment Details</h5>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">UPI App *</label>
                                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                                    <option value="">Select UPI App</option>
                                                    <option value="phonepe">PhonePe</option>
                                                    <option value="gpay">Google Pay</option>
                                                    <option value="paytm">Paytm</option>
                                                    <option value="bhim">BHIM</option>
                                                    <option value="amazonpay">Amazon Pay</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="e.g., 9876543210@ybl" required>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID *</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter UPI transaction ID" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Reference Number</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter reference number">
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Date & Time *</label>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                                    <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                                    <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Account Linked</label>
                                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Bank name (optional)">
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Screenshot/Proof Upload</label>
                                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center file-upload-area">
                                                <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                                <p class="text-sm text-gray-600 mb-2">Upload transaction screenshot</p>
                                                <input type="file" class="hidden" id="upi-screenshot" accept="image/*,.pdf">
                                                <button type="button" class="btn-secondary" onclick="document.getElementById('upi-screenshot').click()">
                                                    <i class="fas fa-upload mr-2"></i> Choose File
                                                </button>
                                                <p class="text-xs text-gray-500 mt-2">Max file size: 5MB (JPG, PNG, PDF)</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" id="upi-verified" class="mr-2" required>
                                            <label for="upi-verified" class="text-sm text-gray-700">I verify that this UPI transaction is successful</label>
                                        </div>
                                    </div>

                                    <!-- Cash Payment Details -->
                                    <div class="payment-details" id="cash-payment-details">
                                        <h5 class="font-semibold mb-3">Cash Payment Details</h5>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Amount Received *</label>
                                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter amount received" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Change Given</label>
                                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter change amount">
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Cash Received By</label>
                                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter staff name">
                                        </div>
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" id="cash-counted" class="mr-2" required>
                                            <label for="cash-counted" class="text-sm text-gray-700">I confirm the cash amount has been counted and verified</label>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" id="receipt-amount-paid" placeholder="Enter amount paid" onchange="updateReceiptAmountPaid()">
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                                        <textarea class="w-full p-2 border border-gray-300 rounded-lg" rows="3" placeholder="Add any remarks here" id="receipt-remarks"></textarea>
                                    </div>
                                </div>

                                <!-- Billing Summary -->
                                <div>
                                    <h4 class="text-lg font-semibold mb-4">Billing Summary</h4>

                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Sub Total:</span>
                                            <span class="font-semibold" id="receipt-sub-total">₹ 0</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Tax/GST (5%):</span>
                                            <span class="font-semibold" id="receipt-tax-amount">₹ 0</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Additional Discount:</span>
                                            <span class="font-semibold" id="receipt-additional-discount">₹ 0</span>
                                        </div>
                                        <div class="flex justify-between text-lg font-bold border-t pt-2">
                                            <span>Grand Total:</span>
                                            <span id="receipt-grand-total">₹ 0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="receipt-actions">
                            <button type="button" class="btn-secondary" onclick="prevStep(7)">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-3">
                                <button type="button" class="btn-primary" onclick="submitStep(7)">
                                    <i class="fas fa-check mr-2"></i> Create Receipt
                                </button>
                                <button type="button" class="btn-primary" style="background: linear-gradient(135deg, #28a745, #20c997);" onclick="generateReceiptPDF()">
                                    <i class="fas fa-file-pdf mr-2"></i> Generate PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Patient Modal -->
    <div id="search-patient-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Search Patient</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeSearchPatientModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search by Patient ID or Name</label>
                    <div class="relative">
                        <input type="text" id="patient-search-input" class="w-full p-2 pl-10 border border-gray-300 rounded-lg" placeholder="Enter patient ID or name">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>

                <div class="search-results sleek-card" id="search-results">
                    <!-- Search results will be displayed here -->
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" class="btn-primary" onclick="searchPatient()">
                        <i class="fas fa-search mr-2"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Appointment Modal -->
    <div id="schedule-appointment-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800" id="appointment-title">Schedule Appointment</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeScheduleAppointmentModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient ID *</label>
                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Doctor/Therapist *</label>
                        <select class="w-full p-2 border border-gray-300 rounded-lg" required id="appointment-doctor">
                            <option value="">Select</option>
                            <option value="dr_sakshi">Dr. Sakshi</option>
                            <option value="dr_kavya">Dr. Kavya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Date *</label>
                        <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Time Slot *</label>
                        <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                            <option value="">Select Time</option>
                            <option value="09:00">09:00 AM</option>
                            <option value="09:30">09:30 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="10:30">10:30 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="11:30">11:30 AM</option>
                            <option value="14:00">02:00 PM</option>
                            <option value="14:30">02:30 PM</option>
                            <option value="15:00">03:00 PM</option>
                            <option value="15:30">03:30 PM</option>
                            <option value="16:00">04:00 PM</option>
                            <option value="16:30">04:30 PM</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Type</label>
                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="appointment-type" readonly>
                </div>

                <!-- Create Receipt Option in Appointment Modal -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Create Receipt for this Appointment</label>
                    <button type="button" class="btn-primary w-full" onclick="createReceiptFromAppointment()">
                        <i class="fas fa-receipt mr-2"></i> Create Receipt
                    </button>
                </div>

                <div class="flex justify-end">
                    <button type="button" class="btn-primary" onclick="scheduleAppointment()">
                        <i class="fas fa-calendar-check mr-2"></i> Schedule Appointment
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Receipt Modal -->
    <div id="create-receipt-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Create Receipt</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeCreateReceiptModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- Patient Information Section -->
                <div class="sleek-card p-6 mb-6">
                    <h4 class="text-lg font-semibold mb-4">Patient Information</h4>
                    <div class="receipt-patient-info">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="standalone-receipt-patient-name" placeholder="Enter patient name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patient ID</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="standalone-receipt-patient-id" placeholder="Enter patient ID">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="standalone-receipt-patient-phone" placeholder="Enter phone number">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                            <select class="w-full p-2 border border-gray-300 rounded-lg" id="standalone-receipt-payment-status">
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="partial">Partial</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Services Section -->
                <div class="sleek-card p-6 mb-6">
                    <h4 class="text-lg font-semibold mb-4">Services</h4>

                    <!-- Services Header -->
                    <div class="receipt-header">
                        <div>SERVICE</div>
                        <div>AMOUNT</div>
                        <div>DISCOUNT</div>
                        <div>TOTAL</div>
                        <div>ACTION</div>
                    </div>

                    <!-- Services Container -->
                    <div id="standalone-receipt-services-container">
                        <div class="receipt-service-row">
                            <div>
                                <select class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-select" onchange="updateStandaloneReceiptServiceAmount(this)">
                                    <option value="">Select Service</option>
                                    <!-- Services will be populated by JavaScript -->
                                </select>
                            </div>
                            <div>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-amount" placeholder="Amount" onchange="updateStandaloneReceiptServiceTotal(this)">
                            </div>
                            <div>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-discount" placeholder="Discount" min="0" onchange="updateStandaloneReceiptServiceTotal(this)">
                            </div>
                            <div>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-total" placeholder="Total" readonly>
                            </div>
                            <div>
                                <button type="button" class="text-red-500 hover:text-red-700" onclick="removeStandaloneReceiptServiceRow(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn-secondary mt-4" onclick="addStandaloneReceiptServiceRow()">
                        <i class="fas fa-plus mr-2"></i> Add Another Service
                    </button>
                </div>

                <!-- Payment & Summary Section -->
                <div class="sleek-card p-6 mb-6">
                    <div class="receipt-summary">
                        <!-- Payment Details -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Payment Details</h4>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Mode</label>
                                <div class="payment-modes">
                                    <div class="payment-mode-option" data-mode="cash" onclick="selectStandaloneReceiptPaymentMode(this)">
                                        <i class="fas fa-money-bill-wave text-xl mb-2"></i>
                                        <div>Cash</div>
                                    </div>
                                    <div class="payment-mode-option" data-mode="card" onclick="selectStandaloneReceiptPaymentMode(this)">
                                        <i class="fas fa-credit-card text-xl mb-2"></i>
                                        <div>Card</div>
                                    </div>
                                    <div class="payment-mode-option" data-mode="upi" onclick="selectStandaloneReceiptPaymentMode(this)">
                                        <i class="fas fa-mobile-alt text-xl mb-2"></i>
                                        <div>UPI</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Payment Details -->
                            <div class="payment-details" id="standalone-card-payment-details">
                                <h5 class="font-semibold mb-3">Card Payment Details</h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Card Type *</label>
                                        <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                            <option value="">Select Card Type</option>
                                            <option value="visa">Visa</option>
                                            <option value="mastercard">MasterCard</option>
                                            <option value="amex">American Express</option>
                                            <option value="rupay">RuPay</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Card Number *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter 16-digit card number" maxlength="16" required>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date *</label>
                                        <input type="month" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">CVV *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="CVV" maxlength="4" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Card Holder Name *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Name as on card" required>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter transaction ID" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter bank name" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Authorization Code</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter authorization code (if any)">
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Date & Time *</label>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                        <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    </div>
                                </div>
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" id="standalone-save-card-consent" class="mr-2">
                                    <label for="standalone-save-card-consent" class="text-sm text-gray-700">I consent to save card details for future transactions</label>
                                </div>
                            </div>

                            <!-- UPI Payment Details -->
                            <div class="payment-details" id="standalone-upi-payment-details">
                                <h5 class="font-semibold mb-3">UPI Payment Details</h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">UPI App *</label>
                                        <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                            <option value="">Select UPI App</option>
                                            <option value="phonepe">PhonePe</option>
                                            <option value="gpay">Google Pay</option>
                                            <option value="paytm">Paytm</option>
                                            <option value="bhim">BHIM</option>
                                            <option value="amazonpay">Amazon Pay</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="e.g., 9876543210@ybl" required>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID *</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter UPI transaction ID" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Reference Number</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter reference number">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Date & Time *</label>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                            <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Bank Account Linked</label>
                                        <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Bank name (optional)">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Screenshot/Proof Upload</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center file-upload-area">
                                        <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                        <p class="text-sm text-gray-600 mb-2">Upload transaction screenshot</p>
                                        <input type="file" class="hidden" id="standalone-upi-screenshot" accept="image/*,.pdf">
                                        <button type="button" class="btn-secondary" onclick="document.getElementById('standalone-upi-screenshot').click()">
                                            <i class="fas fa-upload mr-2"></i> Choose File
                                        </button>
                                        <p class="text-xs text-gray-500 mt-2">Max file size: 5MB (JPG, PNG, PDF)</p>
                                    </div>
                                </div>
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" id="standalone-upi-verified" class="mr-2" required>
                                    <label for="standalone-upi-verified" class="text-sm text-gray-700">I verify that this UPI transaction is successful</label>
                                </div>
                            </div>

                            <!-- Cash Payment Details -->
                            <div class="payment-details" id="standalone-cash-payment-details">
                                <h5 class="font-semibold mb-3">Cash Payment Details</h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Received *</label>
                                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter amount received" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Change Given</label>
                                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter change amount">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Cash Received By</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter staff name">
                                </div>
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" id="standalone-cash-counted" class="mr-2" required>
                                    <label for="standalone-cash-counted" class="text-sm text-gray-700">I confirm the cash amount has been counted and verified</label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" id="standalone-receipt-amount-paid" placeholder="Enter amount paid" onchange="updateStandaloneReceiptAmountPaid()">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                                <textarea class="w-full p-2 border border-gray-300 rounded-lg" rows="3" placeholder="Add any remarks here" id="standalone-receipt-remarks"></textarea>
                            </div>
                        </div>

                        <!-- Billing Summary -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Billing Summary</h4>

                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Sub Total:</span>
                                    <span class="font-semibold" id="standalone-receipt-sub-total">₹ 0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tax/GST (5%):</span>
                                    <span class="font-semibold" id="standalone-receipt-tax-amount">₹ 0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Additional Discount:</span>
                                    <span class="font-semibold" id="standalone-receipt-additional-discount">₹ 0</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold border-t pt-2">
                                    <span>Grand Total:</span>
                                    <span id="standalone-receipt-grand-total">₹ 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="receipt-actions">
                    <button type="button" class="btn-secondary" onclick="closeCreateReceiptModal()">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </button>
                    <div class="flex space-x-3">
                        <button type="button" class="btn-primary" onclick="submitStandaloneReceipt()">
                            <i class="fas fa-check mr-2"></i> Create Receipt
                        </button>
                        <button type="button" class="btn-primary" style="background: linear-gradient(135deg, #28a745, #20c997);" onclick="generateStandaloneReceiptPDF()">
                            <i class="fas fa-file-pdf mr-2"></i> Generate PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Membership Modal -->
    <div id="create-membership-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Create Membership</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeCreateMembershipModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- Membership Card -->
                <div class="membership-card">
                    <h3>HEALIN WELLNESS PRIME CARD</h3>
                    <p>Valid for 6 months • Appointment only</p>
                    <div class="flex justify-between items-center mt-4">
                        <div>
                            <div class="text-2xl font-bold">₹ 1,499</div>
                            <div class="text-sm opacity-80">Card Price</div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold">₹ 33,000+</div>
                            <div class="text-sm opacity-80">Perceived Value</div>
                        </div>
                    </div>
                </div>

                <!-- Patient Information -->
                <div class="sleek-card p-6 mb-6">
                    <h4 class="text-lg font-semibold mb-4">Patient Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-patient-name" placeholder="Enter patient name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patient ID</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-patient-id" placeholder="Enter patient ID">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                            <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-patient-age" placeholder="Enter age">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-patient-dob">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-patient-phone" placeholder="Enter phone number">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Membership ID</label>
                            <div class="flex">
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-id" placeholder="Auto-generated" readonly>
                                <button type="button" class="ml-2 btn-secondary" onclick="generateMembershipId()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Membership Benefits -->
                <div class="sleek-card p-6 mb-6">
                    <h4 class="text-lg font-semibold mb-4">Membership Benefits</h4>
                    <div class="membership-benefits">
                        <div class="benefit-item">
                            <h5 class="font-semibold">A. HEALTH & PHYSIOTHERAPY BENEFITS (≈ ₹ 11,500 Value)</h5>
                            <ul class="list-disc pl-5 mt-2">
                                <li>Free Full-Body Check-up (worth ₹ 1,500)</li>
                                <li>First & Second Physio Sessions @ ₹ 299 each (regular ₹ 1,400)</li>
                                <li>Third Physio or Detox Session @ 50 % off (≈ ₹ 700)</li>
                                <li>Free Doctor Consult (Weight / Fatty Liver / Diabetes)</li>
                            </ul>
                        </div>
                        <div class="benefit-item">
                            <h5 class="font-semibold">B. SKIN + HAIR GLOW BENEFITS (≈ ₹ 9,500 Value)</h5>
                            <ul class="list-disc pl-5 mt-2">
                                <li>Skin Detox / Cryo-Glow Facial @ ₹ 799 (regular ₹ 1,800)</li>
                                <li>Hair Vital & Scalp Detox @ ₹ 699 (regular ₹ 1,500)</li>
                                <li>Buy 1 Get 1 FREE (Skin or Hair) - Valid Mon–Thu only</li>
                                <li>₹ 1,000 Beauty Cash Voucher</li>
                            </ul>
                        </div>
                        <div class="benefit-item">
                            <h5 class="font-semibold">C. STAY & WEEKEND RETREAT BENEFITS (≈ ₹ 8,000 Value)</h5>
                            <ul class="list-disc pl-5 mt-2">
                                <li>₹ 2,000 Stay Voucher (2-night minimum)</li>
                                <li>1-Night Weekend Reset Stay @ ₹ 2,499 (regular ₹ 5,000)</li>
                                <li>Group Stay Bonus - Two or more guests get ₹ 500 Calm Coins each</li>
                            </ul>
                        </div>
                        <div class="benefit-item">
                            <h5 class="font-semibold">D. REWARDS & REFERRALS (≈ ₹ 4,000 Value)</h5>
                            <ul class="list-disc pl-5 mt-2">
                                <li>Calm Coins Wallet (up to ₹ 3,000)</li>
                                <li>Referral Bonus ₹ 1,000 Each</li>
                                <li>Group Session Credit ₹ 500 Each</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="sleek-card p-6 mb-6">
                    <h4 class="text-lg font-semibold mb-4">Payment Details</h4>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Mode</label>
                        <div class="payment-modes">
                            <div class="payment-mode-option" data-mode="cash" onclick="selectMembershipPaymentMode(this)">
                                <i class="fas fa-money-bill-wave text-xl mb-2"></i>
                                <div>Cash</div>
                            </div>
                            <div class="payment-mode-option" data-mode="card" onclick="selectMembershipPaymentMode(this)">
                                <i class="fas fa-credit-card text-xl mb-2"></i>
                                <div>Card</div>
                            </div>
                            <div class="payment-mode-option" data-mode="upi" onclick="selectMembershipPaymentMode(this)">
                                <i class="fas fa-mobile-alt text-xl mb-2"></i>
                                <div>UPI</div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Payment Details -->
                    <div class="payment-details" id="membership-card-payment-details">
                        <h5 class="font-semibold mb-3">Card Payment Details</h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Type *</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    <option value="">Select Card Type</option>
                                    <option value="visa">Visa</option>
                                    <option value="mastercard">MasterCard</option>
                                    <option value="amex">American Express</option>
                                    <option value="rupay">RuPay</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Number *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter 16-digit card number" maxlength="16" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date *</label>
                                <input type="month" class="w-full p-2 border border-gray-300 rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">CVV *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="CVV" maxlength="4" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Holder Name *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Name as on card" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter transaction ID" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter bank name" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Authorization Code</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter authorization code (if any)">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Date & Time *</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
                            </div>
                        </div>
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="membership-save-card-consent" class="mr-2">
                            <label for="membership-save-card-consent" class="text-sm text-gray-700">I consent to save card details for future transactions</label>
                        </div>
                    </div>

                    <!-- UPI Payment Details -->
                    <div class="payment-details" id="membership-upi-payment-details">
                        <h5 class="font-semibold mb-3">UPI Payment Details</h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">UPI App *</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    <option value="">Select UPI App</option>
                                    <option value="phonepe">PhonePe</option>
                                    <option value="gpay">Google Pay</option>
                                    <option value="paytm">Paytm</option>
                                    <option value="bhim">BHIM</option>
                                    <option value="amazonpay">Amazon Pay</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="e.g., 9876543210@ybl" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID *</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter UPI transaction ID" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Reference Number</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter reference number">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Date & Time *</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                    <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                    <input type="time" class="w-full p-2 border border-gray-300 rounded-lg" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Account Linked</label>
                                <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Bank name (optional)">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Screenshot/Proof Upload</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center file-upload-area">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                <p class="text-sm text-gray-600 mb-2">Upload transaction screenshot</p>
                                <input type="file" class="hidden" id="membership-upi-screenshot" accept="image/*,.pdf">
                                <button type="button" class="btn-secondary" onclick="document.getElementById('membership-upi-screenshot').click()">
                                    <i class="fas fa-upload mr-2"></i> Choose File
                                </button>
                                <p class="text-xs text-gray-500 mt-2">Max file size: 5MB (JPG, PNG, PDF)</p>
                            </div>
                        </div>
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="membership-upi-verified" class="mr-2" required>
                            <label for="membership-upi-verified" class="text-sm text-gray-700">I verify that this UPI transaction is successful</label>
                        </div>
                    </div>

                    <!-- Cash Payment Details -->
                    <div class="payment-details" id="membership-cash-payment-details">
                        <h5 class="font-semibold mb-3">Cash Payment Details</h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Amount Received *</label>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter amount received" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Change Given</label>
                                <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter change amount">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cash Received By</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Enter staff name">
                        </div>
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="membership-cash-counted" class="mr-2" required>
                            <label for="membership-cash-counted" class="text-sm text-gray-700">I confirm the cash amount has been counted and verified</label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Membership Fee</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg bg-gray-50" value="₹ 1,499" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                            <input type="number" class="w-full p-2 border border-gray-300 rounded-lg" id="membership-amount-paid" placeholder="Enter amount paid" value="1499">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="button" class="btn-secondary mr-3" onclick="closeCreateMembershipModal()">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </button>
                    <button type="button" class="btn-primary" onclick="createMembership()">
                        <i class="fas fa-id-card mr-2"></i> Create Membership
                    </button>
                    <button type="button" class="btn-primary ml-3" style="background: linear-gradient(135deg, #28a745, #20c997);" onclick="generateMembershipPDF()">
                        <i class="fas fa-file-pdf mr-2"></i> Generate PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Therapy services data from your matrix
        const therapyServices = [{
                id: 1,
                name: "Spinal Decompression Therapy",
                price: 1200
            },
            {
                id: 2,
                name: "Electro-Laser Joint Relief",
                price: 1100
            },
            {
                id: 3,
                name: "Myofascial + IASTM Release",
                price: 1400
            },
            {
                id: 4,
                name: "Cupping for Chronic Muscle Pain",
                price: 1200
            },
            {
                id: 5,
                name: "Cryo-Spot Therapy",
                price: 1000
            },
            {
                id: 6,
                name: "Therapeutic Ultrasound",
                price: 900
            },
            {
                id: 7,
                name: "Shortwave Diathermy (SWD)",
                price: 1000
            },
            {
                id: 8,
                name: "TENS/IFT Pain Modulation",
                price: 900
            },
            {
                id: 9,
                name: "Posture Correction + Digital Report",
                price: 1500
            },
            {
                id: 10,
                name: "Functional Strength & Mobility Session",
                price: 1000
            },
            {
                id: 11,
                name: "Cervical Postural Rehab",
                price: 1000
            },
            {
                id: 12,
                name: "Lumbar Core Stabilization",
                price: 1000
            },
            {
                id: 13,
                name: "SI Joint Stabilization Protocol",
                price: 1000
            },
            {
                id: 14,
                name: "PCOS Core Strengthening + Pelvic Activation",
                price: 1000
            },
            {
                id: 15,
                name: "Lymphatic Drainage for PCOS/PMS",
                price: 1100
            },
            {
                id: 16,
                name: "Prenatal/Postnatal Movement Therapy",
                price: 1000
            },
            {
                id: 17,
                name: "Balance & Gait Stability (50+)",
                price: 1000
            },
            {
                id: 18,
                name: "Frozen Shoulder Recovery Plan",
                price: 1100
            },
            {
                id: 19,
                name: "Driver Recovery Therapy",
                price: 900
            },
            {
                id: 20,
                name: "Weekend Travel Reset",
                price: 1800
            },
            {
                id: 21,
                name: "Duo Therapy (Foot Reflexology + Head Massage)",
                price: 1200
            },
            {
                id: 22,
                name: "Guided Breathwork + Neuro-Calm Physio",
                price: 1000
            },
            {
                id: 23,
                name: "Sleep Recovery (Infra + Light + Steam)",
                price: 1300
            },
            {
                id: 24,
                name: "TMJ & Migraine Relief",
                price: 1200
            },
            {
                id: 25,
                name: "Light & Sound AV Therapy",
                price: 1500
            },
            {
                id: 26,
                name: "Neurofeedback Brain Reset (EEG)",
                price: 2500
            },
            {
                id: 27,
                name: "HRV Stress Balance Test + Coaching",
                price: 1800
            },
            {
                id: 28,
                name: "Biofeedback Relaxation",
                price: 1500
            },
            {
                id: 29,
                name: "Facial Myofascial Release (with LED)",
                price: 1500
            },
            {
                id: 30,
                name: "Lympho-Skin Slimming",
                price: 1600
            },
            {
                id: 31,
                name: "Cold Steam + Cryo-Glow Boost",
                price: 1400
            },
            {
                id: 32,
                name: "Mud Therapy",
                price: 900
            },
            {
                id: 33,
                name: "Hydro Baths",
                price: 1000
            },
            {
                id: 34,
                name: "Steam Chamber Detox",
                price: 900
            },
            {
                id: 35,
                name: "Colon Hydrotherapy",
                price: 2200
            },
            {
                id: 36,
                name: "Castor Oil Pack Therapy",
                price: 900
            },
            {
                id: 37,
                name: "Infra / Wet Compress",
                price: 700
            },
            {
                id: 38,
                name: "Digestive Cleanse / Fasting Protocol",
                price: 900
            },
            {
                id: 39,
                name: "Diet & Lifestyle Counseling",
                price: 1000
            },
            {
                id: 40,
                name: "Yoga & Mind-Body Therapy",
                price: 800
            },
            {
                id: 41,
                name: "Sound Healing / Meditation",
                price: 1200
            },
            {
                id: 42,
                name: "Group Yoga/Pranayama",
                price: 500
            },
            {
                id: 43,
                name: "Hydration + Meal Rhythm Coaching",
                price: 500
            },
            {
                id: 44,
                name: "Abhyanga (full-body oil massage)",
                price: 1400
            },
            {
                id: 45,
                name: "Udwarthanam (herbal dry rub)",
                price: 1400
            },
            {
                id: 46,
                name: "Shirodhara (oil pour)",
                price: 1800
            },
            {
                id: 47,
                name: "Lepa / Herbal Body Wraps",
                price: 1400
            },
            {
                id: 48,
                name: "Kizhi Swedana (herbal potli)",
                price: 1500
            },
            {
                id: 49,
                name: "Nasya (medicated nasal drops)",
                price: 700
            },
            {
                id: 50,
                name: "Basti (medicated enema)",
                price: 1800
            },
            {
                id: 51,
                name: "Shiv Abhyanga Ritual",
                price: 2000
            },
            {
                id: 52,
                name: "Skin Detox Facial",
                price: 1200
            },
            {
                id: 53,
                name: "Hair & Scalp Detox",
                price: 1200
            },
            {
                id: 65,
                name: "PEMF Cellular Revitalization",
                price: 2200
            },
            {
                id: 66,
                name: "Infra-Steam Sauna + Cold Contrast Bath",
                price: 1300
            }
        ];

        // Mock patient data for search functionality
        const mockPatients = [{
                id: "PT-2023-001",
                name: "Rohan Verma",
                age: 35,
                gender: "Male",
                dob: "1988-05-15",
                phone: "9876543210"
            },
            {
                id: "PT-2023-002",
                name: "Asha Singh",
                age: 28,
                gender: "Female",
                dob: "1995-08-22",
                phone: "9876543211"
            },
            {
                id: "PT-2023-003",
                name: "Meera Sharma",
                age: 42,
                gender: "Female",
                dob: "1981-03-10",
                phone: "9876543212"
            },
            {
                id: "PT-2023-004",
                name: "Jatin Kohli",
                age: 50,
                gender: "Male",
                dob: "1973-11-05",
                phone: "9876543213"
            },
            {
                id: "PT-2023-005",
                name: "Sunita Devi",
                age: 65,
                gender: "Female",
                dob: "1958-07-30",
                phone: "9876543214"
            }
        ];

        // Set current date and time
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            document.getElementById('current-date').value = formattedDate;

            const hours = today.getHours().toString().padStart(2, '0');
            const minutes = today.getMinutes().toString().padStart(2, '0');
            document.getElementById('current-time').value = `${hours}:${minutes}`;

            // Generate initial patient ID
            generatePatientId();

            // Initialize option card selection
            initializeOptionCards();

            // Populate receipt services
            populateReceiptServices();
            populateStandaloneReceiptServices();

            // Generate initial membership ID
            generateMembershipId();
        });

        // Populate receipt services
        function populateReceiptServices() {
            const serviceSelects = document.querySelectorAll('.receipt-service-select');

            serviceSelects.forEach(select => {
                // Clear existing options
                select.innerHTML = '<option value="">Select Service</option>';

                // Add services grouped by category
                const categories = {
                    "Pain & Mobility Restoration": therapyServices.filter(s => s.id <= 10),
                    "Spine & Posture Programs": therapyServices.filter(s => s.id > 10 && s.id <= 13),
                    "Women's Physio & Pelvic Wellness": therapyServices.filter(s => s.id > 13 && s.id <= 16),
                    "Mobility Wellness": therapyServices.filter(s => s.id > 16 && s.id <= 20),
                    "Stress, Neuro & Sleep": therapyServices.filter(s => s.id > 20 && s.id <= 25),
                    "MOAT Therapies": therapyServices.filter(s => s.id > 25 && s.id <= 28),
                    "Skin & Detox": therapyServices.filter(s => s.id > 28 && s.id <= 31),
                    "Detox & Metabolic Reset": therapyServices.filter(s => s.id > 31 && s.id <= 38),
                    "Diet & Yoga": therapyServices.filter(s => s.id > 38 && s.id <= 43),
                    "Ayurveda": therapyServices.filter(s => s.id > 43 && s.id <= 51),
                    "Skin & Hair": therapyServices.filter(s => s.id > 51 && s.id <= 53),
                    "Energy & Cellular": therapyServices.filter(s => s.id > 53)
                };

                // Add categorized services
                for (const [category, services] of Object.entries(categories)) {
                    if (services.length > 0) {
                        const optgroup = document.createElement('optgroup');
                        optgroup.label = category;

                        services.forEach(service => {
                            const option = document.createElement('option');
                            option.value = service.price;
                            option.textContent = `${service.name} - ₹${service.price}`;
                            option.setAttribute('data-name', service.name);
                            optgroup.appendChild(option);
                        });

                        select.appendChild(optgroup);
                    }
                }
            });
        }

        // Populate standalone receipt services
        function populateStandaloneReceiptServices() {
            const serviceSelects = document.querySelectorAll('.standalone-receipt-service-select');

            serviceSelects.forEach(select => {
                // Clear existing options
                select.innerHTML = '<option value="">Select Service</option>';

                // Add services grouped by category
                const categories = {
                    "Pain & Mobility Restoration": therapyServices.filter(s => s.id <= 10),
                    "Spine & Posture Programs": therapyServices.filter(s => s.id > 10 && s.id <= 13),
                    "Women's Physio & Pelvic Wellness": therapyServices.filter(s => s.id > 13 && s.id <= 16),
                    "Mobility Wellness": therapyServices.filter(s => s.id > 16 && s.id <= 20),
                    "Stress, Neuro & Sleep": therapyServices.filter(s => s.id > 20 && s.id <= 25),
                    "MOAT Therapies": therapyServices.filter(s => s.id > 25 && s.id <= 28),
                    "Skin & Detox": therapyServices.filter(s => s.id > 28 && s.id <= 31),
                    "Detox & Metabolic Reset": therapyServices.filter(s => s.id > 31 && s.id <= 38),
                    "Diet & Yoga": therapyServices.filter(s => s.id > 38 && s.id <= 43),
                    "Ayurveda": therapyServices.filter(s => s.id > 43 && s.id <= 51),
                    "Skin & Hair": therapyServices.filter(s => s.id > 51 && s.id <= 53),
                    "Energy & Cellular": therapyServices.filter(s => s.id > 53)
                };

                // Add categorized services
                for (const [category, services] of Object.entries(categories)) {
                    if (services.length > 0) {
                        const optgroup = document.createElement('optgroup');
                        optgroup.label = category;

                        services.forEach(service => {
                            const option = document.createElement('option');
                            option.value = service.price;
                            option.textContent = `${service.name} - ₹${service.price}`;
                            option.setAttribute('data-name', service.name);
                            optgroup.appendChild(option);
                        });

                        select.appendChild(optgroup);
                    }
                }
            });
        }

        // Add receipt service row
        function addReceiptServiceRow() {
            const container = document.getElementById('receipt-services-container');
            const newRow = document.createElement('div');
            newRow.className = 'receipt-service-row';
            newRow.innerHTML = `
                <div>
                    <select class="w-full p-2 border border-gray-300 rounded-lg receipt-service-select" onchange="updateReceiptServiceAmount(this)">
                        <option value="">Select Service</option>
                    </select>
                </div>
                <div>
                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-amount" placeholder="Amount" onchange="updateReceiptServiceTotal(this)">
                </div>
                <div>
                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-discount" placeholder="Discount" min="0" onchange="updateReceiptServiceTotal(this)">
                </div>
                <div>
                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-total" placeholder="Total" readonly>
                </div>
                <div>
                    <button type="button" class="text-red-500 hover:text-red-700" onclick="removeReceiptServiceRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(newRow);

            // Populate services in the new row
            populateReceiptServices();
        }

        // Add standalone receipt service row
        function addStandaloneReceiptServiceRow() {
            const container = document.getElementById('standalone-receipt-services-container');
            const newRow = document.createElement('div');
            newRow.className = 'receipt-service-row';
            newRow.innerHTML = `
                <div>
                    <select class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-select" onchange="updateStandaloneReceiptServiceAmount(this)">
                        <option value="">Select Service</option>
                    </select>
                </div>
                <div>
                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-amount" placeholder="Amount" onchange="updateStandaloneReceiptServiceTotal(this)">
                </div>
                <div>
                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-discount" placeholder="Discount" min="0" onchange="updateStandaloneReceiptServiceTotal(this)">
                </div>
                <div>
                    <input type="number" class="w-full p-2 border border-gray-300 rounded-lg standalone-receipt-service-total" placeholder="Total" readonly>
                </div>
                <div>
                    <button type="button" class="text-red-500 hover:text-red-700" onclick="removeStandaloneReceiptServiceRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(newRow);

            // Populate services in the new row
            populateStandaloneReceiptServices();
        }

        // Remove receipt service row
        function removeReceiptServiceRow(button) {
            const row = button.closest('.receipt-service-row');
            row.remove();
            updateReceiptTotals();
        }

        // Remove standalone receipt service row
        function removeStandaloneReceiptServiceRow(button) {
            const row = button.closest('.receipt-service-row');
            row.remove();
            updateStandaloneReceiptTotals();
        }

        // Update receipt service amount
        function updateReceiptServiceAmount(select) {
            const row = select.closest('.receipt-service-row');
            const amountInput = row.querySelector('.receipt-service-amount');
            const discountInput = row.querySelector('.receipt-service-discount');
            const totalInput = row.querySelector('.receipt-service-total');

            amountInput.value = select.value || 0;
            discountInput.value = 0;
            totalInput.value = select.value || 0;

            updateReceiptTotals();
        }

        // Update standalone receipt service amount
        function updateStandaloneReceiptServiceAmount(select) {
            const row = select.closest('.receipt-service-row');
            const amountInput = row.querySelector('.standalone-receipt-service-amount');
            const discountInput = row.querySelector('.standalone-receipt-service-discount');
            const totalInput = row.querySelector('.standalone-receipt-service-total');

            amountInput.value = select.value || 0;
            discountInput.value = 0;
            totalInput.value = select.value || 0;

            updateStandaloneReceiptTotals();
        }

        // Update receipt service total
        function updateReceiptServiceTotal(input) {
            const row = input.closest('.receipt-service-row');
            const amountInput = row.querySelector('.receipt-service-amount');
            const discountInput = row.querySelector('.receipt-service-discount');
            const totalInput = row.querySelector('.receipt-service-total');

            const amount = parseFloat(amountInput.value) || 0;
            const discount = parseFloat(discountInput.value) || 0;

            totalInput.value = Math.max(0, amount - discount);

            updateReceiptTotals();
        }

        // Update standalone receipt service total
        function updateStandaloneReceiptServiceTotal(input) {
            const row = input.closest('.receipt-service-row');
            const amountInput = row.querySelector('.standalone-receipt-service-amount');
            const discountInput = row.querySelector('.standalone-receipt-service-discount');
            const totalInput = row.querySelector('.standalone-receipt-service-total');

            const amount = parseFloat(amountInput.value) || 0;
            const discount = parseFloat(discountInput.value) || 0;

            totalInput.value = Math.max(0, amount - discount);

            updateStandaloneReceiptTotals();
        }

        // Update receipt totals
        function updateReceiptTotals() {
            let subTotal = 0;
            const serviceRows = document.querySelectorAll('#receipt-services-container .receipt-service-row');

            serviceRows.forEach(row => {
                const totalInput = row.querySelector('.receipt-service-total');
                const total = parseFloat(totalInput.value) || 0;
                subTotal += total;
            });

            const taxRate = 0.05; // 5% GST
            const taxAmount = subTotal * taxRate;
            const grandTotal = subTotal + taxAmount;

            document.getElementById('receipt-sub-total').textContent = `₹ ${subTotal.toLocaleString('en-IN')}`;
            document.getElementById('receipt-tax-amount').textContent = `₹ ${taxAmount.toLocaleString('en-IN')}`;
            document.getElementById('receipt-grand-total').textContent = `₹ ${grandTotal.toLocaleString('en-IN')}`;

            // Update amount paid field with grand total
            document.getElementById('receipt-amount-paid').value = grandTotal;
        }

        // Update standalone receipt totals
        function updateStandaloneReceiptTotals() {
            let subTotal = 0;
            const serviceRows = document.querySelectorAll('#standalone-receipt-services-container .receipt-service-row');

            serviceRows.forEach(row => {
                const totalInput = row.querySelector('.standalone-receipt-service-total');
                const total = parseFloat(totalInput.value) || 0;
                subTotal += total;
            });

            const taxRate = 0.05; // 5% GST
            const taxAmount = subTotal * taxRate;
            const grandTotal = subTotal + taxAmount;

            document.getElementById('standalone-receipt-sub-total').textContent = `₹ ${subTotal.toLocaleString('en-IN')}`;
            document.getElementById('standalone-receipt-tax-amount').textContent = `₹ ${taxAmount.toLocaleString('en-IN')}`;
            document.getElementById('standalone-receipt-grand-total').textContent = `₹ ${grandTotal.toLocaleString('en-IN')}`;

            // Update amount paid field with grand total
            document.getElementById('standalone-receipt-amount-paid').value = grandTotal;
        }

        // Select receipt payment mode
        function selectReceiptPaymentMode(element) {
            document.querySelectorAll('.payment-mode-option').forEach(mode => {
                mode.classList.remove('selected');
            });
            element.classList.add('selected');

            // Show/hide payment details based on selected mode
            const mode = element.getAttribute('data-mode');
            document.getElementById('cash-payment-details').classList.remove('active');
            document.getElementById('card-payment-details').classList.remove('active');
            document.getElementById('upi-payment-details').classList.remove('active');

            if (mode === 'cash') {
                document.getElementById('cash-payment-details').classList.add('active');
            } else if (mode === 'card') {
                document.getElementById('card-payment-details').classList.add('active');
            } else if (mode === 'upi') {
                document.getElementById('upi-payment-details').classList.add('active');
            }
        }

        // Select standalone receipt payment mode
        function selectStandaloneReceiptPaymentMode(element) {
            document.querySelectorAll('.payment-mode-option').forEach(mode => {
                mode.classList.remove('selected');
            });
            element.classList.add('selected');

            // Show/hide payment details based on selected mode
            const mode = element.getAttribute('data-mode');
            document.getElementById('standalone-cash-payment-details').classList.remove('active');
            document.getElementById('standalone-card-payment-details').classList.remove('active');
            document.getElementById('standalone-upi-payment-details').classList.remove('active');

            if (mode === 'cash') {
                document.getElementById('standalone-cash-payment-details').classList.add('active');
            } else if (mode === 'card') {
                document.getElementById('standalone-card-payment-details').classList.add('active');
            } else if (mode === 'upi') {
                document.getElementById('standalone-upi-payment-details').classList.add('active');
            }
        }

        // Select membership payment mode
        function selectMembershipPaymentMode(element) {
            document.querySelectorAll('.payment-mode-option').forEach(mode => {
                mode.classList.remove('selected');
            });
            element.classList.add('selected');

            // Show/hide payment details based on selected mode
            const mode = element.getAttribute('data-mode');
            document.getElementById('membership-cash-payment-details').classList.remove('active');
            document.getElementById('membership-card-payment-details').classList.remove('active');
            document.getElementById('membership-upi-payment-details').classList.remove('active');

            if (mode === 'cash') {
                document.getElementById('membership-cash-payment-details').classList.add('active');
            } else if (mode === 'card') {
                document.getElementById('membership-card-payment-details').classList.add('active');
            } else if (mode === 'upi') {
                document.getElementById('membership-upi-payment-details').classList.add('active');
            }
        }

        // Update receipt amount paid
        function updateReceiptAmountPaid() {
            const amountPaid = parseFloat(document.getElementById('receipt-amount-paid').value) || 0;
            const grandTotal = parseFloat(document.getElementById('receipt-grand-total').textContent.replace('₹ ', '').replace(/,/g, '')) || 0;

            if (amountPaid < grandTotal) {
                document.getElementById('receipt-payment-status').value = 'partial';
            } else if (amountPaid >= grandTotal) {
                document.getElementById('receipt-payment-status').value = 'paid';
            }
        }

        // Update standalone receipt amount paid
        function updateStandaloneReceiptAmountPaid() {
            const amountPaid = parseFloat(document.getElementById('standalone-receipt-amount-paid').value) || 0;
            const grandTotal = parseFloat(document.getElementById('standalone-receipt-grand-total').textContent.replace('₹ ', '').replace(/,/g, '')) || 0;

            if (amountPaid < grandTotal) {
                document.getElementById('standalone-receipt-payment-status').value = 'partial';
            } else if (amountPaid >= grandTotal) {
                document.getElementById('standalone-receipt-payment-status').value = 'paid';
            }
        }

        // Validate card payment details
        function validateCardPayment() {
            const cardType = document.querySelector('#card-payment-details select').value;
            const cardNumber = document.querySelector('#card-payment-details input[placeholder*="card number"]').value;
            const expiryDate = document.querySelector('#card-payment-details input[type="month"]').value;
            const cvv = document.querySelector('#card-payment-details input[placeholder="CVV"]').value;
            const cardHolder = document.querySelector('#card-payment-details input[placeholder*="card"]').value;
            const transactionId = document.querySelector('#card-payment-details input[placeholder*="transaction ID"]').value;
            const bankName = document.querySelector('#card-payment-details input[placeholder*="bank name"]').value;

            if (!cardType || !cardNumber || !expiryDate || !cvv || !cardHolder || !transactionId || !bankName) {
                alert('Please fill all required card payment details');
                return false;
            }

            if (cardNumber.length !== 16) {
                alert('Please enter a valid 16-digit card number');
                return false;
            }

            if (cvv.length < 3 || cvv.length > 4) {
                alert('Please enter a valid CVV (3-4 digits)');
                return false;
            }

            return true;
        }

        // Validate UPI payment details
        function validateUPIPayment() {
            const upiApp = document.querySelector('#upi-payment-details select').value;
            const upiId = document.querySelector('#upi-payment-details input[placeholder*="UPI ID"]').value;
            const transactionId = document.querySelector('#upi-payment-details input[placeholder*="transaction ID"]').value;
            const verified = document.querySelector('#upi-verified').checked;

            if (!upiApp || !upiId || !transactionId || !verified) {
                alert('Please fill all required UPI payment details and verify the transaction');
                return false;
            }

            // Basic UPI ID validation
            const upiRegex = /^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/;
            if (!upiRegex.test(upiId)) {
                alert('Please enter a valid UPI ID (e.g., 9876543210@ybl)');
                return false;
            }

            return true;
        }

        // Validate cash payment details
        function validateCashPayment() {
            const amountReceived = document.querySelector('#cash-payment-details input[placeholder*="amount received"]').value;
            const counted = document.querySelector('#cash-counted').checked;

            if (!amountReceived || !counted) {
                alert('Please enter amount received and confirm cash verification');
                return false;
            }

            return true;
        }

        // Validate membership card payment details
        function validateMembershipCardPayment() {
            const cardType = document.querySelector('#membership-card-payment-details select').value;
            const cardNumber = document.querySelector('#membership-card-payment-details input[placeholder*="card number"]').value;
            const expiryDate = document.querySelector('#membership-card-payment-details input[type="month"]').value;
            const cvv = document.querySelector('#membership-card-payment-details input[placeholder="CVV"]').value;
            const cardHolder = document.querySelector('#membership-card-payment-details input[placeholder*="card"]').value;
            const transactionId = document.querySelector('#membership-card-payment-details input[placeholder*="transaction ID"]').value;
            const bankName = document.querySelector('#membership-card-payment-details input[placeholder*="bank name"]').value;

            if (!cardType || !cardNumber || !expiryDate || !cvv || !cardHolder || !transactionId || !bankName) {
                alert('Please fill all required card payment details');
                return false;
            }

            if (cardNumber.length !== 16) {
                alert('Please enter a valid 16-digit card number');
                return false;
            }

            if (cvv.length < 3 || cvv.length > 4) {
                alert('Please enter a valid CVV (3-4 digits)');
                return false;
            }

            return true;
        }

        // Validate membership UPI payment details
        function validateMembershipUPIPayment() {
            const upiApp = document.querySelector('#membership-upi-payment-details select').value;
            const upiId = document.querySelector('#membership-upi-payment-details input[placeholder*="UPI ID"]').value;
            const transactionId = document.querySelector('#membership-upi-payment-details input[placeholder*="transaction ID"]').value;
            const verified = document.querySelector('#membership-upi-verified').checked;

            if (!upiApp || !upiId || !transactionId || !verified) {
                alert('Please fill all required UPI payment details and verify the transaction');
                return false;
            }

            // Basic UPI ID validation
            const upiRegex = /^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/;
            if (!upiRegex.test(upiId)) {
                alert('Please enter a valid UPI ID (e.g., 9876543210@ybl)');
                return false;
            }

            return true;
        }

        // Validate membership cash payment details
        function validateMembershipCashPayment() {
            const amountReceived = document.querySelector('#membership-cash-payment-details input[placeholder*="amount received"]').value;
            const counted = document.querySelector('#membership-cash-counted').checked;

            if (!amountReceived || !counted) {
                alert('Please enter amount received and confirm cash verification');
                return false;
            }

            return true;
        }

        // Enhanced submit function for receipts
        function submitReceiptWithValidation() {
            const selectedMode = document.querySelector('.payment-mode-option.selected');
            if (!selectedMode) {
                alert('Please select a payment mode');
                return;
            }

            const mode = selectedMode.getAttribute('data-mode');
            let isValid = false;

            switch (mode) {
                case 'cash':
                    isValid = validateCashPayment();
                    break;
                case 'card':
                    isValid = validateCardPayment();
                    break;
                case 'upi':
                    isValid = validateUPIPayment();
                    break;
            }

            if (isValid) {
                alert('Receipt created successfully with verified payment details!');
                // Here you would typically submit the form data to your backend
            }
        }

        // Enhanced submit function for membership
        function submitMembershipWithValidation() {
            const selectedMode = document.querySelector('.payment-mode-option.selected');
            if (!selectedMode) {
                alert('Please select a payment mode');
                return;
            }

            const mode = selectedMode.getAttribute('data-mode');
            let isValid = false;

            switch (mode) {
                case 'cash':
                    isValid = validateMembershipCashPayment();
                    break;
                case 'card':
                    isValid = validateMembershipCardPayment();
                    break;
                case 'upi':
                    isValid = validateMembershipUPIPayment();
                    break;
            }

            if (isValid) {
                alert('Membership created successfully with verified payment details!');
                // Here you would typically submit the form data to your backend
            }
        }

        // Generate receipt PDF
        function generateReceiptPDF() {
            const element = document.getElementById('step-7');
            const options = {
                margin: 10,
                filename: 'receipt.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            html2pdf().set(options).from(element).save().then(() => {
                alert('PDF receipt downloaded successfully!');
                closeAddPatientModal();
            });
        }

        // Generate standalone receipt PDF
        function generateStandaloneReceiptPDF() {
            const element = document.getElementById('create-receipt-modal');
            const options = {
                margin: 10,
                filename: 'receipt.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            html2pdf().set(options).from(element).save().then(() => {
                alert('PDF receipt downloaded successfully!');
            });
        }

        // Generate membership PDF
        function generateMembershipPDF() {
            const element = document.getElementById('create-membership-modal');
            const options = {
                margin: 10,
                filename: 'membership.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            html2pdf().set(options).from(element).save().then(() => {
                alert('PDF membership downloaded successfully!');
            });
        }

        // Submit standalone receipt
        function submitStandaloneReceipt() {
            submitReceiptWithValidation();
            closeCreateReceiptModal();
        }

        // Create receipt from appointment
        function createReceiptFromAppointment() {
            closeScheduleAppointmentModal();
            openCreateReceiptModal();
        }

        // Initialize option card selection
        function initializeOptionCards() {
            document.querySelectorAll('.option-card').forEach(card => {
                card.addEventListener('click', function() {
                    const parentId = this.parentElement.id;

                    // Remove selected class from all cards in this group
                    this.parentElement.querySelectorAll('.option-card').forEach(c => {
                        c.classList.remove('selected');
                    });

                    // Add selected class to clicked card
                    this.classList.add('selected');
                });
            });
        }

        // Modal open/close functions
        function openAddPatientModal() {
            document.getElementById('add-patient-modal').classList.add('active');
        }

        function closeAddPatientModal() {
            document.getElementById('add-patient-modal').classList.remove('active');
            resetForm();
        }

        function openSearchPatientModal() {
            document.getElementById('search-patient-modal').classList.add('active');
        }

        function closeSearchPatientModal() {
            document.getElementById('search-patient-modal').classList.remove('active');
            document.getElementById('search-results').style.display = 'none';
            document.getElementById('patient-search-input').value = '';
        }

        function openScheduleAppointmentModal(type = 'consultation') {
            document.getElementById('schedule-appointment-modal').classList.add('active');

            if (type === 'therapy') {
                document.getElementById('appointment-title').textContent = 'Schedule Therapy Appointment';
                document.getElementById('appointment-type').value = 'Therapy Session';
                document.getElementById('appointment-doctor').innerHTML = `
                    <option value="">Select</option>
                    <option value="therapist_arshad">Therapist Arshad</option>
                    <option value="therapist_priya">Therapist Priya</option>
                `;
            } else {
                document.getElementById('appointment-title').textContent = 'Schedule Consultation Appointment';
                document.getElementById('appointment-type').value = 'Consultation';
                document.getElementById('appointment-doctor').innerHTML = `
                    <option value="">Select</option>
                    <option value="dr_sakshi">Dr. Sakshi</option>
                    <option value="dr_kavya">Dr. Kavya</option>
                `;
            }
        }

        function closeScheduleAppointmentModal() {
            document.getElementById('schedule-appointment-modal').classList.remove('active');
        }

        // Create Receipt Modal functions
        function openCreateReceiptModal() {
            document.getElementById('create-receipt-modal').classList.add('active');
        }

        function closeCreateReceiptModal() {
            document.getElementById('create-receipt-modal').classList.remove('active');
        }

        // Create Membership Modal functions
        function openCreateMembershipModal() {
            document.getElementById('create-membership-modal').classList.add('active');
        }

        function closeCreateMembershipModal() {
            document.getElementById('create-membership-modal').classList.remove('active');
        }

        // Patient ID Generator
        function generatePatientId() {
            const year = new Date().getFullYear();
            const randomNum = Math.floor(Math.random() * 900) + 100; // 100-999
            const patientId = `PT-${year}-${randomNum}`;
            document.getElementById('patient-id-display').textContent = patientId;
        }

        // Membership ID Generator
        function generateMembershipId() {
            const year = new Date().getFullYear();
            const randomNum = Math.floor(Math.random() * 900) + 100; // 100-999
            const membershipId = `MEM-${year}-${randomNum}`;
            document.getElementById('membership-id').value = membershipId;
        }

        // Search patient functionality
        function searchPatient() {
            const searchTerm = document.getElementById('patient-search-input').value.toLowerCase();
            const resultsContainer = document.getElementById('search-results');

            if (!searchTerm) {
                alert('Please enter a patient ID or name to search');
                return;
            }

            const filteredPatients = mockPatients.filter(patient =>
                patient.id.toLowerCase().includes(searchTerm) ||
                patient.name.toLowerCase().includes(searchTerm)
            );

            if (filteredPatients.length === 0) {
                resultsContainer.innerHTML = '<div class="p-4 text-center text-gray-500">No patients found matching your search</div>';
            } else {
                resultsContainer.innerHTML = filteredPatients.map(patient => `
                    <div class="patient-result" onclick="selectPatient('${patient.id}')">
                        <div class="font-semibold flex items-center">
                            <i class="fas fa-user-circle text-blue-500 mr-2"></i>
                            ${patient.name} <span class="ml-2 text-sm font-normal bg-blue-100 text-blue-800 px-2 py-1 rounded">${patient.id}</span>
                        </div>
                        <div class="text-sm text-gray-600 mt-1">
                            <span class="mr-3"><i class="fas fa-birthday-cake mr-1"></i> ${patient.age} years</span>
                            <span><i class="fas fa-venus-mars mr-1"></i> ${patient.gender}</span>
                        </div>
                        <div class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-phone mr-1"></i> ${patient.phone} | <i class="fas fa-calendar mr-1"></i> ${patient.dob}
                        </div>
                    </div>
                `).join('');
            }

            resultsContainer.style.display = 'block';
        }

        function selectPatient(patientId) {
            const patient = mockPatients.find(p => p.id === patientId);
            if (patient) {
                // Populate membership form with patient data
                document.getElementById('membership-patient-name').value = patient.name;
                document.getElementById('membership-patient-id').value = patient.id;
                document.getElementById('membership-patient-age').value = patient.age;
                document.getElementById('membership-patient-dob').value = patient.dob;
                document.getElementById('membership-patient-phone').value = patient.phone;

                alert(`Patient ${patientId} selected for membership`);
                closeSearchPatientModal();
                openCreateMembershipModal();
            }
        }

        // Create membership
        function createMembership() {
            const patientName = document.getElementById('membership-patient-name').value;
            const patientId = document.getElementById('membership-patient-id').value;
            const membershipId = document.getElementById('membership-id').value;

            if (!patientName || !patientId || !membershipId) {
                alert('Please fill in all required fields');
                return;
            }

            // Validate payment details
            submitMembershipWithValidation();
        }

        // Multi-step form functionality
        let currentStep = 1;
        const totalSteps = 7;

        function updateProgress() {
            const progressPercentage = (currentStep / totalSteps) * 100;
            document.getElementById('form-progress').style.width = `${progressPercentage}%`;

            // Update step indicators
            document.querySelectorAll('.step').forEach((step, index) => {
                const stepNumber = index + 1;
                if (stepNumber < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (stepNumber === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
        }

        function showStep(stepNumber) {
            document.querySelectorAll('.form-step').forEach(step => {
                step.classList.remove('active');
            });
            document.getElementById(`step-${stepNumber}`).classList.add('active');
            currentStep = stepNumber;
            updateProgress();

            // Update receipt data when showing step 7
            if (stepNumber === 7) {
                // Populate patient data in receipt
                document.getElementById('receipt-patient-name').value = document.getElementById('patient-name').value || "Patient Name";
                document.getElementById('receipt-patient-id').value = document.getElementById('patient-id-display').textContent;

                // Initialize receipt services
                populateReceiptServices();
                updateReceiptTotals();
            }
        }

        function submitStep(stepNumber) {
            if (stepNumber === 7) {
                submitReceiptWithValidation();
                return;
            }

            // In a real application, you would submit the form data to the server here
            alert(`Step ${stepNumber} data submitted successfully!`);

            if (stepNumber < totalSteps) {
                showStep(stepNumber + 1);
            } else {
                alert('Patient registration completed successfully!');
                closeAddPatientModal();
            }
        }

        function skipStep(stepNumber) {
            alert(`Step ${stepNumber} skipped.`);

            if (stepNumber < totalSteps) {
                showStep(stepNumber + 1);
            } else {
                alert('Patient registration completed successfully!');
                closeAddPatientModal();
            }
        }

        function prevStep(stepNumber) {
            if (stepNumber > 1) {
                showStep(stepNumber - 1);
            }
        }

        function resetForm() {
            currentStep = 1;
            updateProgress();
            showStep(1);
            document.getElementById('patient-registration-form').reset();
            generatePatientId();
            initializeOptionCards();

            // Reset receipt step
            const receiptContainer = document.getElementById('receipt-services-container');
            receiptContainer.innerHTML = `
                <div class="receipt-service-row">
                    <div>
                        <select class="w-full p-2 border border-gray-300 rounded-lg receipt-service-select" onchange="updateReceiptServiceAmount(this)">
                            <option value="">Select Service</option>
                        </select>
                    </div>
                    <div>
                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-amount" placeholder="Amount" onchange="updateReceiptServiceTotal(this)">
                    </div>
                    <div>
                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-discount" placeholder="Discount" min="0" onchange="updateReceiptServiceTotal(this)">
                    </div>
                    <div>
                        <input type="number" class="w-full p-2 border border-gray-300 rounded-lg receipt-service-total" placeholder="Total" readonly>
                    </div>
                    <div>
                        <button type="button" class="text-red-500 hover:text-red-700" onclick="removeReceiptServiceRow(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;

            // Reset payment modes
            document.querySelectorAll('.payment-mode-option').forEach(mode => {
                mode.classList.remove('selected');
            });

            // Reset receipt totals
            updateReceiptTotals();
        }

        function scheduleAppointment() {
            alert('Appointment scheduled successfully!');
            closeScheduleAppointmentModal();
        }
    </script>
</body>

</html>