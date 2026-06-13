<?php
session_start();
require_once 'config.php';

// Step 1: Check if the form was actually submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inputName = trim($_POST['username'] ?? '');
    $inputPassword = $_POST['password'] ?? '';

    // Step 2: Basic validation
    if (empty($inputName) || empty($inputPassword)) {
        die("Please fill in both fields.");
    }

    try {
        // Step 3: Query the database - Checks Admin, Patient, and Doctor tables using UNION
        $sql = "SELECT 'admin' AS role, adminID AS id, name, password FROM Admin WHERE name = :name
                UNION ALL
                SELECT 'patient' AS role, patientID AS id, name, password FROM Patient WHERE name = :name
                UNION ALL
                SELECT 'doctor' AS role, doctorID AS id, name, password FROM Doctor WHERE name = :name";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['name' => $inputName]);
        $user = $stmt->fetch();

        // Step 4: Verify password and start session
        if ($user && password_verify($inputPassword, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['role'] = $user['role'];
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            session_regenerate_id(true);

            // Step 5: Role-Based Redirect (RBAC)
            if ($user['role'] === 'admin') {
                header("Location: ../html/manage_schedule.html");
                exit;
            } elseif ($user['role'] === 'doctor') {
                header("Location: ../html/manage_schedule.html");
                exit;
            } else {
                header("Location: ../html/book_appointment.html");
                exit;
            }
        } else {
            die("Invalid login credentials.");
        }
        
    } catch (PDOException $e) {
        // THIS is the line that was missing! It closes the try block properly.
        die("Database Error: " . $e->getMessage());
    }

} else {
    die("Invalid request method.");
}
?>