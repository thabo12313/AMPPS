<?php
session_start();
require_once 'config.php';

// RBAC Check: Only logged-in patients can book appointments
if (!isset($_SESSION['loggedin']) {
    die("Access Denied. Please log in.");
}
if ($_SESSION['role'] !== 'patient') {
    die("Access Denied. Only patients can book appointments.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Capture data from HTML form (Matches the 'name' attributes in your HTML exactly)
        $patientID = $_SESSION['id']; 
        $doctorID = $_POST['doctorID'];
        $aptDate = $_POST['dateTime'];
        $aptTime = $_POST['aptTime'];
        $symptoms = trim($_POST['symptoms'] ?? '');

        // 2. Combine Date and Time to match the single DATETIME column in your ERD/SQL
        $finalDateTime = $aptDate . ' ' . $aptTime;

        // 3. Validate inputs
        if (empty($doctorID) || empty($aptDate) || empty($aptTime)) {
            throw new Exception("Please fill in all required fields.");
        }

        // 4. Insert into Database using Prepared Statement (Prevents SQL Injection)
        $sql = "INSERT INTO Appointment (dateTime, status, patientID, doctorID) VALUES (?, 'Pending', ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$finalDateTime, $patientID, $doctorID]);

        // 5. Redirect back to the booking page with a success message
        header("Location: ../html/book_appointment.html?msg=success");
        exit;

    } catch (PDOException $e) {
        // Secure error handling: Log real error, show generic message to user
        error_log("Booking Error: " . $e->getMessage());
        die("An error occurred while booking. Please try again.");
    }
}
?>