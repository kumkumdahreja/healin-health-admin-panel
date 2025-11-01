<?php
// Start session and check if user is logged in
session_start();

// Doctor credentials
$doctor_credentials = [
    'drkavya' => [
        'name' => 'Dr. Kavya',
        'specialty' => 'Specialist Medicine',
        'forms' => ['g', 'h'],
        'password' => '67890'
    ],
    'drsakshi' => [
        'name' => 'Dr. Sakshi',
        'specialty' => 'General Medicine & Ayurveda',
        'forms' => ['a', 'b', 'd'],
        'password' => '24680'
    ]
];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = strtolower($_POST['user_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (isset($doctor_credentials[$user_id]) && $doctor_credentials[$user_id]['password'] === $password) {
        $_SESSION['doctor_id'] = $user_id;
        $_SESSION['doctor_name'] = $doctor_credentials[$user_id]['name'];
        $_SESSION['doctor_specialty'] = $doctor_credentials[$user_id]['specialty'];
        $_SESSION['doctor_forms'] = $doctor_credentials[$user_id]['forms'];
    } else {
        header('Location: doctor-login.php?error=invalid_credentials');
        exit;
    }
} elseif (!isset($_SESSION['doctor_id'])) {
    header('Location: doctor-login.php');
    exit;
}

$current_doctor = [
    'id' => $_SESSION['doctor_id'],
    'name' => $_SESSION['doctor_name'],
    'specialty' => $_SESSION['doctor_specialty'],
    'forms' => $_SESSION['doctor_forms']
];

// Initialize session data if not exists
if (!isset($_SESSION['appointments'])) {
    $_SESSION['appointments'] = [
        [
            'id' => 10045,
            'mrn' => 'MRN-10045',
            'name' => 'Rohan Verma',
            'age' => 34,
            'gender' => 'Male',
            'appointmentNo' => 'A-001',
            'slot' => '09:00 AM',
            'date' => 'Today (Oct 25)',
            'status' => 'pending',
            'isNewPatient' => false,
            'vitals' => [
                'bp' => '120/80',
                'pulse' => '72',
                'temperature' => '98.6°F',
                'weight' => '70 kg',
                'height' => '175 cm'
            ],
            'forms' => [
                'a' => ['filled' => true, 'data' => 'Type 2 Diabetes Mellitus, Hypertension', 'doctor' => 'drsakshi'],
                'b' => ['filled' => true, 'data' => 'Moderate severity, 5 years duration', 'doctor' => 'drsakshi'],
                'c' => ['filled' => true, 'data' => 'Receptionist filled form C', 'doctor' => 'receptionist'],
                'd' => ['filled' => true, 'data' => 'Vata-Pitta dual, Moderate Ama', 'doctor' => 'drsakshi'],
                'e' => ['filled' => true, 'data' => 'Receptionist filled form E', 'doctor' => 'receptionist'],
                'f' => ['filled' => true, 'data' => 'Receptionist filled form F', 'doctor' => 'receptionist'],
                'g' => ['filled' => true, 'data' => '14-Day Program, Intensive, Residential', 'doctor' => 'drkavya'],
                'h' => ['filled' => true, 'data' => 'High Risk (7.2), Multiple complications', 'doctor' => 'drkavya']
            ],
            'prescriptions' => [
                ['doctor' => 'drsakshi', 'medication' => 'Pitta Shamak Churna', 'dosage' => '5g twice daily', 'date' => '2025-09-15'],
                ['doctor' => 'drkavya', 'medication' => 'Metformin', 'dosage' => '500mg once daily', 'date' => '2025-10-20']
            ],
            'therapies' => [
                ['doctor' => 'drsakshi', 'type' => 'Panchakarma', 'frequency' => 'Weekly', 'date' => '2025-09-20'],
                ['doctor' => 'drkavya', 'type' => 'Physical Therapy', 'frequency' => 'Daily', 'date' => '2025-10-25']
            ]
        ],
        [
            'id' => 10046,
            'mrn' => 'MRN-10046',
            'name' => 'Asha Singh',
            'age' => 48,
            'gender' => 'Female',
            'appointmentNo' => 'A-002',
            'slot' => '09:45 AM',
            'date' => 'Today (Oct 25)',
            'status' => 'pending',
            'isNewPatient' => true,
            'vitals' => null,
            'forms' => [
                'c' => ['filled' => true, 'data' => 'Receptionist filled form C', 'doctor' => 'receptionist'],
                'e' => ['filled' => true, 'data' => 'Receptionist filled form E', 'doctor' => 'receptionist'],
                'f' => ['filled' => true, 'data' => 'Receptionist filled form F', 'doctor' => 'receptionist']
            ],
            'prescriptions' => [],
            'therapies' => []
        ],
        [
            'id' => 10047,
            'mrn' => 'MRN-10047',
            'name' => 'Meera Sharma',
            'age' => 29,
            'gender' => 'Female',
            'appointmentNo' => 'A-003',
            'slot' => '10:30 AM',
            'date' => 'Today (Oct 25)',
            'status' => 'pending',
            'isNewPatient' => false,
            'vitals' => [
                'bp' => '110/70',
                'pulse' => '68',
                'temperature' => '98.4°F',
                'weight' => '58 kg',
                'height' => '162 cm'
            ],
            'forms' => [
                'a' => ['filled' => true, 'data' => 'PCOS, Thyroid Disorders', 'doctor' => 'drsakshi'],
                'b' => ['filled' => true, 'data' => 'Mild severity, 2 years duration', 'doctor' => 'drsakshi'],
                'c' => ['filled' => true, 'data' => 'Receptionist filled form C', 'doctor' => 'receptionist'],
                'd' => ['filled' => true, 'data' => 'Pitta Predominant, Low Ama', 'doctor' => 'drsakshi'],
                'e' => ['filled' => true, 'data' => 'Receptionist filled form E', 'doctor' => 'receptionist'],
                'f' => ['filled' => true, 'data' => 'Receptionist filled form F', 'doctor' => 'receptionist']
            ],
            'prescriptions' => [],
            'therapies' => []
        ]
    ];
}

if (!isset($_SESSION['consulted_patients'])) {
    $_SESSION['consulted_patients'] = [];
}

// Helper function to save form data
function saveFormData($appointmentIndex, $formType, $formData)
{
    $_SESSION['appointments'][$appointmentIndex]['forms'][$formType] = [
        'filled' => true,
        'data' => $formData,
        'doctor' => $_SESSION['doctor_id']
    ];

    if (isset($_SESSION['current_appointment'])) {
        $_SESSION['current_appointment']['forms'][$formType] = [
            'filled' => true,
            'data' => $formData,
            'doctor' => $_SESSION['doctor_id']
        ];
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $appointmentId = $_POST['appointment_id'] ?? null;

    if ($appointmentId) {
        $appointmentIndex = array_search($appointmentId, array_column($_SESSION['appointments'], 'id'));

        if ($appointmentIndex !== false) {
            switch ($action) {
                case 'start_consultation':
                    $_SESSION['current_appointment'] = $_SESSION['appointments'][$appointmentIndex];
                    $_SESSION['current_appointment']['status'] = 'in-progress';
                    break;

                case 'save_vitals':
                    if (isset($_POST['vitals'])) {
                        $_SESSION['current_appointment']['vitals'] = $_POST['vitals'];
                        $_SESSION['appointments'][$appointmentIndex]['vitals'] = $_POST['vitals'];
                    }
                    break;

                case 'save_form':
                    $formType = $_POST['form_type'] ?? '';
                    $formData = $_POST['form_data'] ?? '';
                    if ($formType && $formData) {
                        $_SESSION['current_appointment']['forms'][$formType] = [
                            'filled' => true,
                            'data' => $formData,
                            'doctor' => $_SESSION['doctor_id']
                        ];
                        $_SESSION['appointments'][$appointmentIndex]['forms'][$formType] = [
                            'filled' => true,
                            'data' => $formData,
                            'doctor' => $_SESSION['doctor_id']
                        ];
                    }
                    break;

                case 'save_prescription':
                    $medication = $_POST['medication'] ?? '';
                    $dosage = $_POST['dosage'] ?? '';
                    $instructions = $_POST['instructions'] ?? '';
                    if ($medication && $dosage) {
                        if (!isset($_SESSION['current_appointment']['prescriptions'])) {
                            $_SESSION['current_appointment']['prescriptions'] = [];
                            $_SESSION['appointments'][$appointmentIndex]['prescriptions'] = [];
                        }
                        $newPrescription = [
                            'doctor' => $_SESSION['doctor_id'],
                            'medication' => $medication,
                            'dosage' => $dosage,
                            'instructions' => $instructions,
                            'date' => date('Y-m-d H:i:s')
                        ];
                        $_SESSION['current_appointment']['prescriptions'][] = $newPrescription;
                        $_SESSION['appointments'][$appointmentIndex]['prescriptions'][] = $newPrescription;
                    }
                    break;

                case 'save_therapy':
                    $therapyType = $_POST['therapy_type'] ?? '';
                    $frequency = $_POST['frequency'] ?? '';
                    $duration = $_POST['duration'] ?? '';
                    $instructions = $_POST['instructions'] ?? '';
                    if ($therapyType && $frequency) {
                        if (!isset($_SESSION['current_appointment']['therapies'])) {
                            $_SESSION['current_appointment']['therapies'] = [];
                            $_SESSION['appointments'][$appointmentIndex]['therapies'] = [];
                        }
                        $newTherapy = [
                            'doctor' => $_SESSION['doctor_id'],
                            'type' => $therapyType,
                            'frequency' => $frequency,
                            'duration' => $duration,
                            'instructions' => $instructions,
                            'date' => date('Y-m-d H:i:s')
                        ];
                        $_SESSION['current_appointment']['therapies'][] = $newTherapy;
                        $_SESSION['appointments'][$appointmentIndex]['therapies'][] = $newTherapy;
                    }
                    break;

                case 'save_doctor_forms':
                    if ($current_doctor['id'] === 'drsakshi') {
                        // Save Dr. Sakshi's forms (A, B, D)
                        $formAData = "Primary: " . ($_POST['primary_diagnosis'] ?? '') .
                            " | Conditions: " . (isset($_POST['conditions']) ? implode(', ', $_POST['conditions']) : '') .
                            " | Notes: " . ($_POST['form_a_notes'] ?? '');

                        $formBData = "Duration: " . ($_POST['condition_duration'] ?? '') .
                            " | Severity: " . ($_POST['severity_level'] ?? '') .
                            " | Symptoms: " . ($_POST['form_b_notes'] ?? '');

                        $formDData = "Dosha: " . ($_POST['dosha_type'] ?? '') .
                            " | Ama: " . ($_POST['ama_level'] ?? '') .
                            " | Agni: " . ($_POST['agni_level'] ?? '') .
                            " | Notes: " . ($_POST['form_d_notes'] ?? '');

                        // Save forms
                        saveFormData($appointmentIndex, 'a', $formAData);
                        saveFormData($appointmentIndex, 'b', $formBData);
                        saveFormData($appointmentIndex, 'd', $formDData);
                    } elseif ($current_doctor['id'] === 'drkavya') {
                        // Save Dr. Kavya's forms (G, H)
                        $formGData = "Program: " . ($_POST['program_type'] ?? '') .
                            " | Intensity: " . ($_POST['program_intensity'] ?? '') .
                            " | Format: " . ($_POST['program_format'] ?? '') .
                            " | Notes: " . ($_POST['form_g_notes'] ?? '');

                        $formHData = "Severity: " . ($_POST['condition_severity'] ?? '') .
                            " | Complications: " . (isset($_POST['complications']) ? implode(', ', $_POST['complications']) : '') .
                            " | Risk: " . ($_POST['risk_level'] ?? '') .
                            " | Notes: " . ($_POST['form_h_notes'] ?? '');

                        // Save forms
                        saveFormData($appointmentIndex, 'g', $formGData);
                        saveFormData($appointmentIndex, 'h', $formHData);
                    }
                    break;

                case 'end_consultation':
                    // Generate report
                    $reportContent = generateConsultationReport($_SESSION['current_appointment'], $current_doctor);

                    // Move to consulted patients
                    $consultedPatient = $_SESSION['current_appointment'];
                    $consultedPatient['status'] = 'consulted';
                    $consultedPatient['consulted_by'] = $current_doctor['name'];
                    $consultedPatient['consultation_date'] = date('Y-m-d H:i:s');
                    $consultedPatient['report_content'] = $reportContent;

                    $_SESSION['consulted_patients'][] = $consultedPatient;

                    // Remove from current appointments
                    unset($_SESSION['appointments'][$appointmentIndex]);
                    $_SESSION['appointments'] = array_values($_SESSION['appointments']);

                    // Trigger report download
                    $_SESSION['download_report'] = [
                        'filename' => 'consultation_report_' . $consultedPatient['mrn'] . '_' . date('Ymd_His') . '.txt',
                        'content' => $reportContent
                    ];

                    unset($_SESSION['current_appointment']);

                    // Redirect to dashboard
                    header('Location: ' . $_SERVER['PHP_SELF'] . '?success=consultation_completed');
                    exit;
                    break;
            }
        }
    }

    // Redirect to avoid form resubmission
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Handle report download
if (isset($_SESSION['download_report'])) {
    $report = $_SESSION['download_report'];
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="' . $report['filename'] . '"');
    echo $report['content'];
    unset($_SESSION['download_report']);
    exit;
}

$currentAppointment = $_SESSION['current_appointment'] ?? null;
$pendingAppointments = array_filter($_SESSION['appointments'], fn($appt) => $appt['status'] === 'pending');
$consultedPatients = $_SESSION['consulted_patients'] ?? [];

// Function to generate consultation report
function generateConsultationReport($appointment, $doctor)
{
    $report = "HEAL IN HEALTH - CONSULTATION REPORT\n";
    $report .= "==========================================\n\n";

    $report .= "PATIENT INFORMATION:\n";
    $report .= "-------------------\n";
    $report .= "Name: " . $appointment['name'] . "\n";
    $report .= "MRN: " . $appointment['mrn'] . "\n";
    $report .= "Patient ID: " . $appointment['id'] . "\n";
    $report .= "Age: " . $appointment['age'] . " | Gender: " . $appointment['gender'] . "\n";
    $report .= "Appointment: " . $appointment['appointmentNo'] . " | Slot: " . $appointment['slot'] . " | Date: " . $appointment['date'] . "\n";
    $report .= "Consultation Date: " . date('F j, Y g:i A') . "\n";
    $report .= "Consulting Doctor: " . $doctor['name'] . " (" . $doctor['specialty'] . ")\n";
    $report .= "Patient Type: " . ($appointment['isNewPatient'] ? "New Patient" : "Follow-up Patient") . "\n\n";

    if ($appointment['vitals']) {
        $report .= "VITAL SIGNS:\n";
        $report .= "------------\n";
        $report .= "Blood Pressure: " . $appointment['vitals']['bp'] . "\n";
        $report .= "Pulse Rate: " . $appointment['vitals']['pulse'] . "\n";
        $report .= "Temperature: " . $appointment['vitals']['temperature'] . "\n";
        $report .= "Weight: " . $appointment['vitals']['weight'] . " | Height: " . $appointment['vitals']['height'] . "\n\n";
    }

    $report .= "MEDICAL ASSESSMENTS:\n";
    $report .= "--------------------\n";
    foreach ($appointment['forms'] as $formType => $formData) {
        if ($formData['filled']) {
            $doctorName = $formData['doctor'] === 'drsakshi' ? 'Dr. Sakshi' : ($formData['doctor'] === 'drkavya' ? 'Dr. Kavya' : 'Receptionist');
            $report .= "Form " . strtoupper($formType) . " (" . $doctorName . "):\n";
            $report .= $formData['data'] . "\n\n";
        }
    }

    if (!empty($appointment['prescriptions'])) {
        $report .= "PRESCRIPTIONS:\n";
        $report .= "--------------\n";
        foreach ($appointment['prescriptions'] as $index => $prescription) {
            $doctorName = $prescription['doctor'] === 'drsakshi' ? 'Dr. Sakshi' : 'Dr. Kavya';
            $report .= ($index + 1) . ". " . $prescription['medication'] . " (" . $prescription['dosage'] . ")\n";
            if (!empty($prescription['instructions'])) {
                $report .= "   Instructions: " . $prescription['instructions'] . "\n";
            }
            $report .= "   Prescribed by: " . $doctorName . " on " . $prescription['date'] . "\n\n";
        }
    }

    if (!empty($appointment['therapies'])) {
        $report .= "THERAPY SCHEDULES:\n";
        $report .= "------------------\n";
        foreach ($appointment['therapies'] as $index => $therapy) {
            $doctorName = $therapy['doctor'] === 'drsakshi' ? 'Dr. Sakshi' : 'Dr. Kavya';
            $report .= ($index + 1) . ". " . $therapy['type'] . "\n";
            $report .= "   Frequency: " . $therapy['frequency'] . "\n";
            $report .= "   Duration: " . $therapy['duration'] . "\n";
            if (!empty($therapy['instructions'])) {
                $report .= "   Instructions: " . $therapy['instructions'] . "\n";
            }
            $report .= "   Scheduled by: " . $doctorName . " on " . $therapy['date'] . "\n\n";
        }
    }

    $report .= "CONSULTATION SUMMARY:\n";
    $report .= "---------------------\n";
    $report .= "✓ Patient assessment completed\n";
    $report .= "✓ Treatment plan provided\n";
    $report .= "✓ Prescriptions issued\n";
    $report .= "✓ Therapies scheduled\n";
    $report .= "✓ Follow-up appointment recommended\n\n";

    $report .= "RECOMMENDATIONS:\n";
    $report .= "----------------\n";
    $report .= "- Follow prescribed medication schedule\n";
    $report .= "- Attend scheduled therapy sessions\n";
    $report .= "- Maintain healthy lifestyle as discussed\n";
    $report .= "- Schedule follow-up appointment in " . ($appointment['isNewPatient'] ? "2 weeks" : "1 month") . "\n\n";

    $report .= "DOCTOR'S SIGNATURE:\n";
    $report .= "___________________\n";
    $report .= $doctor['name'] . "\n";
    $report .= $doctor['specialty'] . "\n";
    $report .= "Heal In Health Clinic\n";
    $report .= "Date: " . date('F j, Y') . "\n";
    $report .= "Time: " . date('g:i A') . "\n";

    return $report;
}

// Show success message if consultation completed
if (isset($_GET['success']) && $_GET['success'] === 'consultation_completed') {
    echo "<script>alert('Consultation completed successfully! Report downloaded.');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Heal In Health</title>
    <link rel="shortcut icon" href="../../images/logo/favicon.png" type="image/x-icon" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-accent: #004d77;
            --sidebar-bg: #f8f9fa;
            --main-bg: #f4f6f9;
            --dark-text: #212529;
            --card-shadow: 0 5px 15px -3px rgba(0, 0, 0, 0.04), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: var(--dark-text);
            min-height: 100vh;
        }

        .sleek-card {
            background: white;
            border-radius: 0.75rem;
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

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .status-badge {
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
        }

        .status-pending {
            background-color: #fce8e8;
            color: #d93025;
        }

        .status-checked {
            background-color: #e6f4ea;
            color: #34a853;
        }

        .status-in-progress {
            background-color: #e8f0fe;
            color: #1a73e8;
        }

        .status-consulted {
            background-color: #e8f4fd;
            color: #1976d2;
        }

        .patient-card {
            cursor: pointer;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s;
            border-left: 5px solid var(--primary-accent);
        }

        .patient-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
        }

        .form-section {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .form-section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary-accent);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 1rem;
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: var(--primary-accent);
            color: white;
        }

        .btn-primary:hover {
            background-color: #003d5f;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .consultation-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .patient-info-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info-card {
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 0.5rem;
        }

        .info-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--dark-text);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 0.75rem;
            padding: 2rem;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .therapy-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background-color: #f8f9fa;
            border-radius: 0.375rem;
            margin-bottom: 0.5rem;
        }

        .doctor-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .doctor-option {
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .doctor-option:hover {
            border-color: var(--primary-accent);
        }

        .doctor-option.selected {
            border-color: var(--primary-accent);
            background-color: rgba(0, 77, 119, 0.05);
        }

        .doctor-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .doctor-specialty {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Patient Panel Styles */
        #patient-overview-panel {
            position: fixed;
            top: 0;
            right: 0;
            width: 800px;
            height: 100vh;
            background-color: white;
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.15);
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 30;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        #patient-overview-panel.active {
            transform: translateX(0);
        }

        .panel-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            background-color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .panel-content {
            padding: 1.5rem;
            flex: 1;
            overflow-y: auto;
        }

        .close-panel {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
        }

        .close-panel:hover {
            color: #495057;
        }

        /* Multi-step form styles */
        .form-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }

        .form-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: #e9ecef;
            transform: translateY(-50%);
            z-index: 1;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 2px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .step.active {
            border-color: var(--primary-accent);
            background: var(--primary-accent);
            color: white;
        }

        .step.completed {
            border-color: #28a745;
            background: #28a745;
            color: white;
        }

        .step-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        /* Doctor-specific badges */
        .doctor-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .badge-sakshi {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .badge-kavya {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }

        .badge-receptionist {
            background-color: #e8f5e8;
            color: #2e7d32;
        }

        .history-item {
            border-left: 4px solid #e9ecef;
            padding-left: 1rem;
            margin-bottom: 1rem;
        }

        .history-item.sakshi {
            border-left-color: #1565c0;
        }

        .history-item.kavya {
            border-left-color: #7b1fa2;
        }

        .history-item.receptionist {
            border-left-color: #2e7d32;
        }

        .consulted-patient-card {
            border-left: 5px solid #28a745;
            opacity: 0.8;
        }

        .consulted-patient-card:hover {
            opacity: 1;
        }

        .patient-status-new {
            border-left: 5px solid #e74c3c;
        }

        .patient-status-followup {
            border-left: 5px solid #3498db;
        }

        .consultation-progress {
            background: linear-gradient(90deg, #4CAF50, #8BC34A);
            height: 4px;
            border-radius: 2px;
            margin-top: 10px;
            transition: width 0.3s ease;
        }
    </style>
</head>

<body class="flex">
    <!-- Sidebar -->
    <div id="sidebar" class="w-64 bg-gray-50 h-screen overflow-y-auto flex flex-col">
        <div class="p-4 border-b border-gray-200 flex justify-center items-center h-20">
            <img src="../../images/logo/logo.png" alt="Clinic Logo" class="h-10">
        </div>

        <nav class="mt-4 flex-grow">
            <a href="#dashboard" class="nav-link active" data-target="dashboard-main">
                <span class="nav-link-text">
                    <span class="mr-3">📊</span>
                    My Workspace
                </span>
            </a>
            <a href="#appointments" class="nav-link" data-target="appointments-view">
                <span class="nav-link-text">
                    <span class="mr-3">📅</span>
                    Full Schedule
                </span>
            </a>
            <a href="#ongoing" class="nav-link" data-target="patients-list-view">
                <span class="nav-link-text">
                    <span class="mr-3">👥</span>
                    Ongoing Treatments
                </span>
            </a>
            <a href="#records" class="nav-link" data-target="records-view">
                <span class="nav-link-text">
                    <span class="mr-3">📁</span>
                    Medical Records
                </span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-200 mt-auto">
            <a href="../index.php" class="nav-link justify-center text-center bg-white hover:bg-red-50" style="color: #D32F2F;">
                <span class="mr-2">➡️</span>
                Sign Out
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="flex-1 p-6 overflow-y-auto">
        <!-- Dashboard View -->
        <div id="dashboard-main" class="content-section active">
            <header class="pb-6 mb-8 border-b border-gray-200">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800" id="doctor-greeting">Hello <?php echo $current_doctor['name']; ?>!</h2>
                <p class="text-gray-500 mt-1">Ready for your consultations? Here is your daily overview.</p>
            </header>

            <!-- Current Appointments -->
            <div class="sleek-card p-6 mb-8">
                <h3 class="text-xl font-semibold mb-4 flex items-center">
                    <span class="mr-3">🕒</span>
                    Current Appointments (<?php echo count($pendingAppointments); ?>)
                </h3>

                <div id="appointments-queue" class="space-y-4">
                    <?php if (empty($pendingAppointments)): ?>
                        <p class="text-gray-500 text-center py-4">No pending appointments scheduled for today.</p>
                    <?php else: ?>
                        <?php foreach ($pendingAppointments as $appointment): ?>
                            <div class="patient-card sleek-card p-4 flex justify-between items-center <?php echo $appointment['isNewPatient'] ? 'patient-status-new' : 'patient-status-followup'; ?>"
                                onclick="openPatientOverview(<?php echo $appointment['id']; ?>)">
                                <div>
                                    <div class="text-xs font-medium text-gray-500"><?php echo $appointment['slot']; ?> • <?php echo $appointment['appointmentNo']; ?></div>
                                    <div class="text-lg font-semibold text-gray-800"><?php echo $appointment['name']; ?></div>
                                    <div class="text-sm text-gray-600"><?php echo $appointment['mrn']; ?> | <?php echo $appointment['age']; ?> / <?php echo $appointment['gender']; ?></div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <?php echo $appointment['isNewPatient'] ? '🆕 New Patient' : '↻ Follow-up'; ?>
                                        <?php if (!$appointment['vitals']): ?>
                                            | 📝 Vitals Needed
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span class="status-badge status-pending">
                                    Pending
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Consulted Patients Section -->
            <?php if (!empty($consultedPatients)): ?>
                <div class="sleek-card p-6">
                    <h3 class="text-xl font-semibold mb-4 flex items-center">
                        <span class="mr-3">✅</span>
                        Patients Seen Today (<?php echo count($consultedPatients); ?>)
                    </h3>

                    <div class="space-y-4">
                        <?php foreach ($consultedPatients as $patient): ?>
                            <div class="consulted-patient-card sleek-card p-4 flex justify-between items-center">
                                <div>
                                    <div class="text-xs font-medium text-gray-500"><?php echo $patient['slot']; ?> • <?php echo $patient['appointmentNo']; ?></div>
                                    <div class="text-lg font-semibold text-gray-800"><?php echo $patient['name']; ?></div>
                                    <div class="text-sm text-gray-600"><?php echo $patient['mrn']; ?> | <?php echo $patient['age']; ?> / <?php echo $patient['gender']; ?></div>
                                    <div class="text-xs text-gray-500 mt-1">Consulted by: <?php echo $patient['consulted_by']; ?> at <?php echo date('g:i A', strtotime($patient['consultation_date'])); ?></div>
                                </div>
                                <span class="status-badge status-consulted">
                                    Consulted
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Full Schedule View -->
        <div id="appointments-view" class="content-section p-6">
            <h2 class="text-2xl font-bold text-gray-800 pb-4 border-b border-gray-200">Full Appointment Schedule</h2>

            <!-- Pending Appointments -->
            <div class="sleek-card p-6 mb-8">
                <h3 class="text-xl font-semibold mb-4">Pending Appointments (<?php echo count($pendingAppointments); ?>)</h3>
                <div class="space-y-4">
                    <?php if (empty($pendingAppointments)): ?>
                        <p class="text-gray-500 text-center py-4">No pending appointments.</p>
                    <?php else: ?>
                        <?php foreach ($pendingAppointments as $appointment): ?>
                            <div class="patient-card sleek-card p-4 flex justify-between items-center <?php echo $appointment['isNewPatient'] ? 'patient-status-new' : 'patient-status-followup'; ?>">
                                <div>
                                    <div class="text-xs font-medium text-gray-500"><?php echo $appointment['slot']; ?> • <?php echo $appointment['appointmentNo']; ?></div>
                                    <div class="text-lg font-semibold text-gray-800"><?php echo $appointment['name']; ?></div>
                                    <div class="text-sm text-gray-600"><?php echo $appointment['mrn']; ?> | <?php echo $appointment['age']; ?> / <?php echo $appointment['gender']; ?></div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <?php echo $appointment['isNewPatient'] ? '🆕 New Patient' : '↻ Follow-up'; ?>
                                    </div>
                                </div>
                                <span class="status-badge status-pending">Pending</span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Consulted Appointments -->
            <div class="sleek-card p-6">
                <h3 class="text-xl font-semibold mb-4">Consulted Appointments (<?php echo count($consultedPatients); ?>)</h3>
                <div class="space-y-4">
                    <?php if (empty($consultedPatients)): ?>
                        <p class="text-gray-500 text-center py-4">No consultations completed today.</p>
                    <?php else: ?>
                        <?php foreach ($consultedPatients as $patient): ?>
                            <div class="consulted-patient-card sleek-card p-4 flex justify-between items-center">
                                <div>
                                    <div class="text-xs font-medium text-gray-500"><?php echo $patient['slot']; ?> • <?php echo $patient['appointmentNo']; ?></div>
                                    <div class="text-lg font-semibold text-gray-800"><?php echo $patient['name']; ?></div>
                                    <div class="text-sm text-gray-600"><?php echo $patient['mrn']; ?> | <?php echo $patient['age']; ?> / <?php echo $patient['gender']; ?></div>
                                    <div class="text-xs text-gray-500 mt-1">Consulted by: <?php echo $patient['consulted_by']; ?> at <?php echo date('g:i A', strtotime($patient['consultation_date'])); ?></div>
                                </div>
                                <span class="status-badge status-consulted">Consulted</span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Other Views -->
        <div id="patients-list-view" class="content-section p-6">
            <h2 class="text-2xl font-bold text-gray-800 pb-4 border-b border-gray-200">Ongoing Treatment Cohort</h2>
            <div id="ongoing-patients-content" class="mt-6">
                <!-- Ongoing patients content would go here -->
            </div>
        </div>

        <div id="records-view" class="content-section p-6">
            <h2 class="text-2xl font-bold text-gray-800 pb-4 border-b border-gray-200">Medical Records</h2>
            <div id="records-content" class="mt-6">
                <!-- Records content would go here -->
            </div>
        </div>
    </div>

    <!-- Patient Overview Panel (Right Side Panel) -->
    <div id="patient-overview-panel">
        <div class="panel-header">
            <button class="close-panel" onclick="closePatientOverview()">×</button>
            <h3 id="patient-name-title" class="text-xl font-bold text-gray-800">Patient Name</h3>
            <p id="patient-mrn-detail" class="text-sm text-gray-500">MRN: N/A</p>
            <div id="patient-details-summary" class="mt-2 text-sm text-gray-600"></div>
        </div>

        <div class="panel-content">
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3 mb-6">
                <button
                    onclick="openPrescriptionModal()"
                    class="flex-1 py-3 text-white font-semibold rounded-lg transition duration-200 shadow-md flex items-center justify-center text-sm"
                    style="background-color: var(--primary-accent);">
                    <span class="mr-2 text-xl">💊</span>
                    New Prescription
                </button>
                <button
                    onclick="openTherapyModal()"
                    class="flex-1 py-3 text-white font-semibold rounded-lg transition duration-200 shadow-md flex items-center justify-center text-sm"
                    style="background-color: #4CAF50;">
                    <span class="mr-2 text-xl">📅</span>
                    Schedule Therapy
                </button>
                <button
                    onclick="openReferralModal()"
                    class="flex-1 py-3 text-white font-semibold rounded-lg transition duration-200 shadow-md flex items-center justify-center text-sm"
                    style="background-color: #6c757d;">
                    <span class="mr-2 text-xl">👨‍⚕️</span>
                    Refer Doctor
                </button>
                <button
                    onclick="openDoctorForms()"
                    class="flex-1 py-3 text-white font-semibold rounded-lg transition duration-200 shadow-md flex items-center justify-center text-sm"
                    style="background-color: #9C27B0;">
                    <span class="mr-2 text-xl">📝</span>
                    Fill Assessment
                </button>
            </div>

            <!-- Patient Information -->
            <div id="patient-info-display" class="space-y-6">
                <!-- Patient information will be populated here -->
            </div>

            <!-- End Consultation Button -->
            <div class="action-buttons mt-8">
                <form method="POST" class="w-full">
                    <input type="hidden" name="action" value="end_consultation">
                    <input type="hidden" name="appointment_id" id="current-appointment-id" value="">
                    <button type="submit" class="btn btn-success w-full py-3 text-lg">
                        ✅ End Consultation & Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="prescription-modal" class="modal">
        <div class="modal-content">
            <h3 class="text-xl font-semibold mb-4">Add Prescription</h3>
            <form method="POST" id="prescription-form">
                <input type="hidden" name="action" value="save_prescription">
                <input type="hidden" name="appointment_id" id="prescription-appointment-id" value="">
                <div class="form-group">
                    <label class="form-label">Medication</label>
                    <input type="text" class="form-input" name="medication" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Dosage</label>
                    <input type="text" class="form-input" name="dosage" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Instructions</label>
                    <textarea class="form-textarea" name="instructions" placeholder="Special instructions for the patient..."></textarea>
                </div>
                <div class="action-buttons">
                    <button type="submit" class="btn btn-primary">Save Prescription</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('prescription-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div id="therapy-modal" class="modal">
        <div class="modal-content">
            <h3 class="text-xl font-semibold mb-4">Schedule Therapy</h3>
            <form method="POST" id="therapy-form">
                <input type="hidden" name="action" value="save_therapy">
                <input type="hidden" name="appointment_id" id="therapy-appointment-id" value="">
                <div class="form-group">
                    <label class="form-label">Therapy Type</label>
                    <select class="form-select" name="therapy_type" required>
                        <option value="">Select Therapy</option>
                        <option value="physical">Physical Therapy</option>
                        <option value="respiratory">Respiratory Therapy</option>
                        <option value="occupational">Occupational Therapy</option>
                        <option value="speech">Speech Therapy</option>
                        <option value="panchakarma">Panchakarma</option>
                        <option value="yoga">Yoga Therapy</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Frequency</label>
                    <input type="text" class="form-input" name="frequency" placeholder="e.g., Daily, Weekly, Twice a week" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Duration</label>
                    <input type="text" class="form-input" name="duration" placeholder="e.g., 2 weeks, 1 month" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Special Instructions</label>
                    <textarea class="form-textarea" name="instructions" placeholder="Any special instructions for the therapy..."></textarea>
                </div>
                <div class="action-buttons">
                    <button type="submit" class="btn btn-primary">Schedule Therapy</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('therapy-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div id="referral-modal" class="modal">
        <div class="modal-content">
            <h3 class="text-xl font-semibold mb-4">Refer to Another Doctor</h3>
            <div class="doctor-options">
                <div class="doctor-option" data-doctor="drkavya">
                    <div class="doctor-name">Dr. Kavya</div>
                    <div class="doctor-specialty">Specialist Medicine</div>
                </div>
                <div class="doctor-option" data-doctor="drsakshi">
                    <div class="doctor-name">Dr. Sakshi</div>
                    <div class="doctor-specialty">General Medicine & Ayurveda</div>
                </div>
            </div>
            <div class="form-group mt-4">
                <label class="form-label">Referral Reason</label>
                <textarea class="form-textarea" id="referral-reason" placeholder="Explain the reason for referral..." required></textarea>
            </div>
            <div class="action-buttons mt-4">
                <button type="button" class="btn btn-primary" onclick="submitReferral()">Submit Referral</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('referral-modal')">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Doctor Forms Modal -->
    <div id="doctor-forms-modal" class="modal">
        <div class="modal-content">
            <div id="forms-modal-content">
                <!-- Forms content will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        // Mock patient data
        const mockPatientData = <?php echo json_encode(array_merge($pendingAppointments, $consultedPatients)); ?>;

        // Current doctor info
        const currentDoctor = <?php echo json_encode($current_doctor); ?>;

        // Set up navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all links
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));

                // Add active class to clicked link
                this.classList.add('active');

                // Hide all content sections
                document.querySelectorAll('.content-section').forEach(section => {
                    section.classList.remove('active');
                });

                // Show target section
                const targetId = this.getAttribute('data-target');
                document.getElementById(targetId).classList.add('active');
            });
        });

        // Open patient overview panel
        function openPatientOverview(patientId) {
            const data = mockPatientData.find(p => p.id === patientId);
            if (!data) return;

            // Update panel header
            document.getElementById('patient-name-title').textContent = data.name;
            document.getElementById('patient-mrn-detail').textContent = `MRN: ${data.mrn}`;
            document.getElementById('patient-details-summary').innerHTML = `
                <div class="text-sm">
                    <span class="font-semibold">Age:</span> ${data.age} |
                    <span class="font-semibold">Gender:</span> ${data.gender} |
                    <span class="font-semibold">Appointment:</span> ${data.appointmentNo} • ${data.slot} • ${data.date}
                </div>
                <div class="text-sm mt-1">
                    <span class="font-semibold">Patient Type:</span> ${data.isNewPatient ? '🆕 New Patient' : '↻ Follow-up Patient'}
                </div>
            `;

            // Update current appointment ID
            document.getElementById('current-appointment-id').value = patientId;
            document.getElementById('prescription-appointment-id').value = patientId;
            document.getElementById('therapy-appointment-id').value = patientId;

            // Populate patient information
            const patientInfoDisplay = document.getElementById('patient-info-display');
            patientInfoDisplay.innerHTML = '';

            // Add vitals if available
            if (data.vitals) {
                const vitalsHtml = `
                    <div class="form-section">
                        <div class="form-section-title">Vital Signs</div>
                        <div class="patient-info-section">
                            <div class="info-card">
                                <div class="info-title">Blood Pressure</div>
                                <div class="info-value">${data.vitals.bp}</div>
                            </div>
                            <div class="info-card">
                                <div class="info-title">Pulse Rate</div>
                                <div class="info-value">${data.vitals.pulse}</div>
                            </div>
                            <div class="info-card">
                                <div class="info-title">Temperature</div>
                                <div class="info-value">${data.vitals.temperature}</div>
                            </div>
                            <div class="info-card">
                                <div class="info-title">Weight & Height</div>
                                <div class="info-value">${data.vitals.weight} / ${data.vitals.height}</div>
                            </div>
                        </div>
                    </div>
                `;
                patientInfoDisplay.innerHTML += vitalsHtml;
            } else {
                // Add vitals form for new patients
                patientInfoDisplay.innerHTML += `
                    <div class="form-section">
                        <div class="form-section-title">Vital Signs</div>
                        <form method="POST" id="vitals-form">
                            <input type="hidden" name="action" value="save_vitals">
                            <input type="hidden" name="appointment_id" value="${patientId}">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label class="form-label">Blood Pressure</label>
                                    <input type="text" class="form-input" name="vitals[bp]" placeholder="e.g., 120/80" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Pulse Rate</label>
                                    <input type="text" class="form-input" name="vitals[pulse]" placeholder="e.g., 72" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Temperature</label>
                                    <input type="text" class="form-input" name="vitals[temperature]" placeholder="e.g., 98.6°F" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Weight</label>
                                    <input type="text" class="form-input" name="vitals[weight]" placeholder="e.g., 70 kg" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Height</label>
                                    <input type="text" class="form-input" name="vitals[height]" placeholder="e.g., 175 cm" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Save Vitals</button>
                        </form>
                    </div>
                `;
            }

            // Add receptionist forms
            let receptionistForms = '';
            Object.entries(data.forms).forEach(([formType, formData]) => {
                if (formData.filled && formData.doctor === 'receptionist') {
                    receptionistForms += `
                        <div class="info-card">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="info-title">Form ${formType.toUpperCase()}</div>
                                    <div class="info-value">${formData.data}</div>
                                </div>
                                <span class="doctor-badge badge-receptionist">Receptionist</span>
                            </div>
                        </div>
                    `;
                }
            });

            if (receptionistForms) {
                patientInfoDisplay.innerHTML += `
                    <div class="form-section">
                        <div class="form-section-title">Receptionist Forms</div>
                        <div class="space-y-3">
                            ${receptionistForms}
                        </div>
                    </div>
                `;
            }

            // Add other doctors' forms
            let otherDoctorsForms = '';
            Object.entries(data.forms).forEach(([formType, formData]) => {
                if (formData.filled && formData.doctor !== 'receptionist' && formData.doctor !== currentDoctor.id) {
                    const doctorName = formData.doctor === 'drsakshi' ? 'Dr. Sakshi' : 'Dr. Kavya';
                    const badgeClass = formData.doctor === 'drsakshi' ? 'badge-sakshi' : 'badge-kavya';
                    otherDoctorsForms += `
                        <div class="info-card">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="info-title">Form ${formType.toUpperCase()}</div>
                                    <div class="info-value">${formData.data}</div>
                                </div>
                                <span class="doctor-badge ${badgeClass}">${doctorName}</span>
                            </div>
                        </div>
                    `;
                }
            });

            if (otherDoctorsForms) {
                patientInfoDisplay.innerHTML += `
                    <div class="form-section">
                        <div class="form-section-title">Other Doctors' Assessments</div>
                        <div class="space-y-3">
                            ${otherDoctorsForms}
                        </div>
                    </div>
                `;
            }

            // Add prescriptions history
            if (data.prescriptions && data.prescriptions.length > 0) {
                let prescriptionsHtml = '';
                data.prescriptions.forEach(prescription => {
                    const doctorName = prescription.doctor === 'drsakshi' ? 'Dr. Sakshi' : 'Dr. Kavya';
                    const badgeClass = prescription.doctor === 'drsakshi' ? 'badge-sakshi' : 'badge-kavya';
                    const historyClass = prescription.doctor === 'drsakshi' ? 'sakshi' : 'kavya';

                    prescriptionsHtml += `
                        <div class="history-item ${historyClass}">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-semibold">${prescription.medication}</div>
                                    <div class="text-sm text-gray-600">${prescription.dosage}</div>
                                    ${prescription.instructions ? `<div class="text-sm text-gray-500">Instructions: ${prescription.instructions}</div>` : ''}
                                    <div class="text-xs text-gray-500">${prescription.date}</div>
                                </div>
                                <span class="doctor-badge ${badgeClass}">${doctorName}</span>
                            </div>
                        </div>
                    `;
                });

                patientInfoDisplay.innerHTML += `
                    <div class="form-section">
                        <div class="form-section-title">Prescription History</div>
                        ${prescriptionsHtml}
                    </div>
                `;
            }

            // Add therapies history
            if (data.therapies && data.therapies.length > 0) {
                let therapiesHtml = '';
                data.therapies.forEach(therapy => {
                    const doctorName = therapy.doctor === 'drsakshi' ? 'Dr. Sakshi' : 'Dr. Kavya';
                    const badgeClass = therapy.doctor === 'drsakshi' ? 'badge-sakshi' : 'badge-kavya';
                    const historyClass = therapy.doctor === 'drsakshi' ? 'sakshi' : 'kavya';

                    therapiesHtml += `
                        <div class="history-item ${historyClass}">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-semibold">${therapy.type}</div>
                                    <div class="text-sm text-gray-600">Frequency: ${therapy.frequency}</div>
                                    <div class="text-sm text-gray-600">Duration: ${therapy.duration}</div>
                                    ${therapy.instructions ? `<div class="text-sm text-gray-500">Instructions: ${therapy.instructions}</div>` : ''}
                                    <div class="text-xs text-gray-500">${therapy.date}</div>
                                </div>
                                <span class="doctor-badge ${badgeClass}">${doctorName}</span>
                            </div>
                        </div>
                    `;
                });

                patientInfoDisplay.innerHTML += `
                    <div class="form-section">
                        <div class="form-section-title">Therapy History</div>
                        ${therapiesHtml}
                    </div>
                `;
            }

            // Show the panel
            document.getElementById('patient-overview-panel').classList.add('active');
        }

        // Close patient overview panel
        function closePatientOverview() {
            document.getElementById('patient-overview-panel').classList.remove('active');
        }

        // Modal functions
        function openPrescriptionModal() {
            document.getElementById('prescription-modal').classList.add('active');
        }

        function openTherapyModal() {
            document.getElementById('therapy-modal').classList.add('active');
        }

        function openReferralModal() {
            document.getElementById('referral-modal').classList.add('active');

            // Set up doctor selection
            document.querySelectorAll('.doctor-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.doctor-option').forEach(o => o.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });
        }

        // Enhanced form handling for doctor-specific forms
        function openDoctorForms() {
            const patientId = document.getElementById('current-appointment-id').value;
            if (!patientId) {
                alert('Please select a patient first');
                return;
            }

            const formsModalContent = document.getElementById('forms-modal-content');
            const currentAppointment = mockPatientData.find(p => p.id === parseInt(patientId));

            if (currentDoctor.id === 'drsakshi') {
                // Dr. Sakshi's forms (A, B, D)
                formsModalContent.innerHTML = `
                    <h3 class="text-xl font-semibold mb-4">Medical Assessment Forms - Dr. Sakshi</h3>
                    <p class="text-gray-600 mb-4">General Medicine & Ayurveda Assessment</p>
                    
                    <div class="form-steps">
                        <div class="step active" data-step="1">
                            1
                            <div class="step-label">Form A</div>
                        </div>
                        <div class="step" data-step="2">
                            2
                            <div class="step-label">Form B</div>
                        </div>
                        <div class="step" data-step="3">
                            3
                            <div class="step-label">Form D</div>
                        </div>
                    </div>

                    <form id="doctor-forms-form" method="POST">
                        <input type="hidden" name="action" value="save_doctor_forms">
                        <input type="hidden" name="appointment_id" value="${patientId}">

                        <!-- Step 1: Form A - Medical Conditions -->
                        <div class="form-step active" id="step-1">
                            <div class="form-section">
                                <h4 class="form-section-title">Form A: Medical Conditions Assessment</h4>
                                <div class="form-group">
                                    <label class="form-label">Primary Diagnosis</label>
                                    <select class="form-select" name="primary_diagnosis">
                                        <option value="">Select Primary Condition</option>
                                        <option value="Type 2 Diabetes Mellitus">Type 2 Diabetes Mellitus</option>
                                        <option value="Hypertension">Hypertension</option>
                                        <option value="PCOS">PCOS</option>
                                        <option value="Thyroid Disorders">Thyroid Disorders</option>
                                        <option value="Metabolic Syndrome">Metabolic Syndrome</option>
                                        <option value="Obesity">Obesity</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Secondary Conditions</label>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" name="conditions[]" value="Dyslipidemia" class="mr-2">
                                            Dyslipidemia
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="conditions[]" value="Chronic Fatigue" class="mr-2">
                                            Chronic Fatigue
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="conditions[]" value="Insomnia" class="mr-2">
                                            Insomnia
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="conditions[]" value="Digestive Issues" class="mr-2">
                                            Digestive Issues
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Clinical Notes</label>
                                    <textarea class="form-textarea" name="form_a_notes" placeholder="Enter detailed clinical assessment..." rows="4">${currentAppointment.forms.a?.filled ? currentAppointment.forms.a.data : ''}</textarea>
                                </div>
                            </div>
                            <div class="form-navigation">
                                <button type="button" class="btn btn-secondary" onclick="prevStep()" disabled>Previous</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                            </div>
                        </div>

                        <!-- Step 2: Form B - Condition Severity -->
                        <div class="form-step" id="step-2">
                            <div class="form-section">
                                <h4 class="form-section-title">Form B: Condition Severity Assessment</h4>
                                <div class="form-group">
                                    <label class="form-label">Duration of Condition</label>
                                    <select class="form-select" name="condition_duration">
                                        <option value="">Select Duration</option>
                                        <option value="<1 year">Less than 1 year</option>
                                        <option value="1-3 years">1-3 years</option>
                                        <option value="3-5 years">3-5 years</option>
                                        <option value="5-10 years">5-10 years</option>
                                        <option value=">10 years">More than 10 years</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Severity Level</label>
                                    <select class="form-select" name="severity_level">
                                        <option value="">Select Severity</option>
                                        <option value="Mild">Mild</option>
                                        <option value="Moderate">Moderate</option>
                                        <option value="Severe">Severe</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Symptoms Description</label>
                                    <textarea class="form-textarea" name="form_b_notes" placeholder="Describe symptoms, frequency, and impact on daily life..." rows="4">${currentAppointment.forms.b?.filled ? currentAppointment.forms.b.data : ''}</textarea>
                                </div>
                            </div>
                            <div class="form-navigation">
                                <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                            </div>
                        </div>

                        <!-- Step 3: Form D - Ayurvedic Assessment -->
                        <div class="form-step" id="step-3">
                            <div class="form-section">
                                <h4 class="form-section-title">Form D: Ayurvedic Constitutional Assessment</h4>
                                <div class="form-group">
                                    <label class="form-label">Dosha Type</label>
                                    <select class="form-select" name="dosha_type">
                                        <option value="">Select Dosha</option>
                                        <option value="Vata">Vata</option>
                                        <option value="Pitta">Pitta</option>
                                        <option value="Kapha">Kapha</option>
                                        <option value="Vata-Pitta">Vata-Pitta</option>
                                        <option value="Pitta-Kapha">Pitta-Kapha</option>
                                        <option value="Vata-Kapha">Vata-Kapha</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ama Level</label>
                                    <select class="form-select" name="ama_level">
                                        <option value="">Select Ama Level</option>
                                        <option value="Low">Low</option>
                                        <option value="Moderate">Moderate</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Agni (Digestive Fire)</label>
                                    <select class="form-select" name="agni_level">
                                        <option value="">Select Agni Level</option>
                                        <option value="Weak">Weak (Manda)</option>
                                        <option value="Normal">Normal (Sama)</option>
                                        <option value="Strong">Strong (Tikshna)</option>
                                        <option value="Variable">Variable (Vishama)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ayurvedic Notes</label>
                                    <textarea class="form-textarea" name="form_d_notes" placeholder="Enter Ayurvedic assessment and recommendations..." rows="4">${currentAppointment.forms.d?.filled ? currentAppointment.forms.d.data : ''}</textarea>
                                </div>
                            </div>
                            <div class="form-navigation">
                                <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                                <button type="submit" class="btn btn-success">Submit All Forms</button>
                            </div>
                        </div>
                    </form>
                `;
            } else {
                // Dr. Kavya's forms (G, H)
                formsModalContent.innerHTML = `
                    <h3 class="text-xl font-semibold mb-4">Specialist Assessment Forms - Dr. Kavya</h3>
                    <p class="text-gray-600 mb-4">Specialist Medicine Assessment</p>
                    
                    <div class="form-steps">
                        <div class="step active" data-step="1">
                            1
                            <div class="step-label">Form G</div>
                        </div>
                        <div class="step" data-step="2">
                            2
                            <div class="step-label">Form H</div>
                        </div>
                    </div>

                    <form id="doctor-forms-form" method="POST">
                        <input type="hidden" name="action" value="save_doctor_forms">
                        <input type="hidden" name="appointment_id" value="${patientId}">

                        <!-- Step 1: Form G - Program Selection -->
                        <div class="form-step active" id="step-1">
                            <div class="form-section">
                                <h4 class="form-section-title">Form G: Program-Specific Inputs</h4>
                                <div class="form-group">
                                    <label class="form-label">Recommended Program</label>
                                    <select class="form-select" name="program_type">
                                        <option value="">Select Program</option>
                                        <option value="1-Day Program">1-Day Program (Assessment)</option>
                                        <option value="3-Day Program">3-Day Program (Short Intensive)</option>
                                        <option value="7-Day Program">7-Day Program (Core Intervention)</option>
                                        <option value="14-Day Program">14-Day Program (Comprehensive)</option>
                                        <option value="21-Day Program">21-Day Program (Intensive Transformation)</option>
                                        <option value="Ongoing Program">Ongoing Program (Chronic Management)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Program Intensity</label>
                                    <select class="form-select" name="program_intensity">
                                        <option value="">Select Intensity</option>
                                        <option value="Light">Light Intensity</option>
                                        <option value="Moderate">Moderate Intensity</option>
                                        <option value="Intensive">Intensive</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Program Format</label>
                                    <select class="form-select" name="program_format">
                                        <option value="">Select Format</option>
                                        <option value="Residential">Residential</option>
                                        <option value="Day-Care">Day-Care</option>
                                        <option value="Outpatient">Outpatient</option>
                                        <option value="Virtual/Hybrid">Virtual/Hybrid</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Program Notes</label>
                                    <textarea class="form-textarea" name="form_g_notes" placeholder="Enter program-specific recommendations..." rows="4">${currentAppointment.forms.g?.filled ? currentAppointment.forms.g.data : ''}</textarea>
                                </div>
                            </div>
                            <div class="form-navigation">
                                <button type="button" class="btn btn-secondary" onclick="prevStep()" disabled>Previous</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                            </div>
                        </div>

                        <!-- Step 2: Form H - Risk Assessment -->
                        <div class="form-step" id="step-2">
                            <div class="form-section">
                                <h4 class="form-section-title">Form H: Risk Stratification</h4>
                                <div class="form-group">
                                    <label class="form-label">Condition Severity (1-10)</label>
                                    <input type="range" class="form-input" name="condition_severity" min="1" max="10" value="5">
                                    <div class="flex justify-between text-sm text-gray-600">
                                        <span>Mild (1-3)</span>
                                        <span>Moderate (4-6)</span>
                                        <span>Severe (7-10)</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Complications Present</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" name="complications[]" value="Cardiac Issues" class="mr-2">
                                            Cardiac Issues
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="complications[]" value="Renal Impairment" class="mr-2">
                                            Renal Impairment
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="complications[]" value="Hepatic Dysfunction" class="mr-2">
                                            Hepatic Dysfunction
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="complications[]" value="Respiratory Issues" class="mr-2">
                                            Respiratory Issues
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Risk Level</label>
                                    <select class="form-select" name="risk_level">
                                        <option value="">Select Risk Level</option>
                                        <option value="Low Risk">Low Risk (Score 0-3)</option>
                                        <option value="Moderate Risk">Moderate Risk (Score 3-6)</option>
                                        <option value="High Risk">High Risk (Score 6-8)</option>
                                        <option value="Very High Risk">Very High Risk (Score 8-10)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Risk Assessment Notes</label>
                                    <textarea class="form-textarea" name="form_h_notes" placeholder="Enter risk assessment and monitoring recommendations..." rows="4">${currentAppointment.forms.h?.filled ? currentAppointment.forms.h.data : ''}</textarea>
                                </div>
                            </div>
                            <div class="form-navigation">
                                <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                                <button type="submit" class="btn btn-success">Submit All Forms</button>
                            </div>
                        </div>
                    </form>
                `;
            }

            initializeFormSteps();

            // Add form submission handler
            document.getElementById('doctor-forms-form').addEventListener('submit', function(e) {
                e.preventDefault();
                submitDoctorForms(this);
            });

            document.getElementById('doctor-forms-modal').classList.add('active');
        }

        // Submit doctor forms
        function submitDoctorForms(form) {
            const formData = new FormData(form);

            fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    alert('Forms submitted successfully!');
                    closeModal('doctor-forms-modal');
                    location.reload(); // Refresh to show updated forms
                })
                .catch(error => {
                    alert('Error submitting forms. Please try again.');
                    console.error('Error:', error);
                });
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Multi-step form functionality
        let currentStep = 1;

        function initializeFormSteps() {
            currentStep = 1;
            updateStepDisplay();
        }

        function nextStep() {
            if (currentStep < getTotalSteps()) {
                currentStep++;
                updateStepDisplay();
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                updateStepDisplay();
            }
        }

        function getTotalSteps() {
            return currentDoctor.id === 'drsakshi' ? 3 : 2;
        }

        function updateStepDisplay() {
            // Update steps
            document.querySelectorAll('.step').forEach((step, index) => {
                const stepNumber = parseInt(step.getAttribute('data-step'));
                step.classList.remove('active', 'completed');

                if (stepNumber === currentStep) {
                    step.classList.add('active');
                } else if (stepNumber < currentStep) {
                    step.classList.add('completed');
                }
            });

            // Update form steps
            document.querySelectorAll('.form-step').forEach((formStep, index) => {
                formStep.classList.remove('active');
                if (parseInt(formStep.id.split('-')[1]) === currentStep) {
                    formStep.classList.add('active');
                }
            });

            // Update navigation buttons
            const prevButtons = document.querySelectorAll('.form-navigation .btn-secondary');
            prevButtons.forEach(btn => {
                btn.disabled = currentStep === 1;
            });
        }

        function submitReferral() {
            const selectedDoctor = document.querySelector('.doctor-option.selected');
            const referralReason = document.getElementById('referral-reason').value;

            if (!selectedDoctor || !referralReason) {
                alert('Please select a doctor and provide a referral reason');
                return;
            }

            const doctorId = selectedDoctor.getAttribute('data-doctor');

            // In a real implementation, this would send data to server
            alert(`Referral to ${selectedDoctor.querySelector('.doctor-name').textContent} submitted successfully!`);
            closeModal('referral-modal');

            // Reset form
            document.querySelectorAll('.doctor-option').forEach(o => o.classList.remove('selected'));
            document.getElementById('referral-reason').value = '';
        }

        // Handle form submissions with alerts
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    // For forms that don't need special handling, just show success message
                    if (!this.id.includes('login')) {
                        setTimeout(() => {
                            alert('Action completed successfully!');
                            if (this.id === 'prescription-form' || this.id === 'therapy-form') {
                                closeModal('prescription-modal');
                                closeModal('therapy-modal');
                            }
                        }, 100);
                    }
                });
            });
        });
    </script>
</body>

</html>
