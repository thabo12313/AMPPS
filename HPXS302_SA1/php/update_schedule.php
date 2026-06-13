<?php
session_start();
require_once 'config.php';

// RBAC Check: Only logged-in doctors or admins can update schedules
if (!isset($_SESSION['loggedin'])) {
    die("Access Denied. Please log in.");
}
if ($_SESSION['role'] !== 'doctor' && $_SESSION['role'] !== 'admin') {
    die("Access Denied. Unauthorized to update schedules.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Capture data from HTML form
        $appointmentID = (int)$_POST['appointmentID'];
        $status = $_POST['status'];
        $notes = trim($_POST['notes'] ?? '');

        // 2. Verify appointment exists in database before updating
        $checkStmt = $pdo->prepare("SELECT appointmentID FROM Appointment WHERE appointmentID = ?");
        $checkStmt->execute([$appointmentID]);

        if ($checkStmt->rowCount() === 0) {
            throw new Exception("Appointment ID not found in database.");
        }

        // 3. Update Database using Prepared Statement
        $sql = "UPDATE Appointment SET status = ?, notes = ? WHERE appointmentID = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status, $notes, $appointmentID]);

        // Sanitize the success message to prevent XSS/HTML Injection before redirecting
           $successUrl = "../html/manage_schedule.html?msg=" . urlencode("Record updated successfully!");
           header("Location: $successUrl");
           exit;

    } catch (PDOException $e) {
            error_log("Update Error: " . $e->getMessage());
            die("An error occurred while updating the record.");
    }
}
?>