<?php
require_once 'config.php';

echo "<h2>Setting up Hospital Database...</h2>";

try {
    // 1. Create Tables
    $pdo->exec("CREATE TABLE Admin (
        adminID INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        accessLevel VARCHAR(50) NOT NULL DEFAULT 'Admin',
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE Patient (
        patientID INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        contactInfo VARCHAR(255) NOT NULL,
        medicalHistory TEXT,
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE Doctor (
        doctorID INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        specialty VARCHAR(100) NOT NULL,
        contactInfo VARCHAR(255) NOT NULL,
        adminID INT NULL,
        password VARCHAR(255) NOT NULL,
        CONSTRAINT fk_doctor_admin FOREIGN KEY (adminID) REFERENCES Admin(adminID) ON DELETE SET NULL
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE Appointment (
        appointmentID INT AUTO_INCREMENT PRIMARY KEY,
        dateTime DATETIME NOT NULL,
        status ENUM('Pending', 'Requested', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
        patientID INT NOT NULL,
        doctorID INT NOT NULL,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_appointment_patient FOREIGN KEY (patientID) REFERENCES Patient(patientID) ON DELETE CASCADE,
        CONSTRAINT fk_appointment_doctor FOREIGN KEY (doctorID) REFERENCES Doctor(doctorID) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    
    echo "<span style='color:green;'>✅ Tables created successfully!</span><br>";

    // 2. Hash the passwords using PHP (This prevents copy-paste truncation completely!)
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $patientPass = password_hash('password123', PASSWORD_DEFAULT);
    $doctorPass = password_hash('doctor123', PASSWORD_DEFAULT);

    // 3. Insert Admin
    $stmt = $pdo->prepare("INSERT INTO Admin (name, accessLevel, password) VALUES (?, ?, ?)");
    $stmt->execute(['Sarah Jenkins', 'Super Admin', $adminPass]);
    echo "<span style='color:green;'>✅ Admin inserted.</span><br>";

    // 4. Insert Patients
    $stmt = $pdo->prepare("INSERT INTO Patient (name, contactInfo, medicalHistory, password) VALUES (?, ?, ?, ?)");
    $stmt->execute(['John Doe', '0711234567', 'No prior conditions.', $patientPass]);
    $stmt->execute(['Jane Eve', '0719876543', 'Allergic to Penicillin.', $patientPass]);
    $stmt->execute(['Mike Brown', '0715551234', 'Previous knee surgery in 2023.', $patientPass]);
    echo "<span style='color:green;'>✅ Patients inserted.</span><br>";

    // 5. Insert Doctors
    $stmt = $pdo->prepare("INSERT INTO Doctor (name, specialty, contactInfo, adminID, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['Dr. Smith', 'General Practitioner', '0711112222', 1, $doctorPass]);
    $stmt->execute(['Dr. Jones', 'Cardiologist', '0713334444', 1, $doctorPass]);
    $stmt->execute(['Dr. Mbeki', 'Pediatrician', '0715556666', NULL, $doctorPass]);
    echo "<span style='color:green;'>✅ Doctors inserted.</span><br>";

    // 6. Insert Appointments
    $stmt = $pdo->prepare("INSERT INTO Appointment (dateTime, status, patientID, doctorID) VALUES (?, ?, ?, ?)");
    $stmt->execute(['2026-06-15 09:00:00', 'Confirmed', 1, 1]);
    $stmt->execute(['2026-06-15 10:00:00', 'Pending', 2, 2]);
    $stmt->execute(['2026-06-18 14:00:00', 'Requested', 3, 3]);
    $stmt->execute(['2026-06-20 11:00:00', 'Cancelled', 1, 2]);
    echo "<span style='color:green;'>✅ Appointments inserted.</span><br><br>";

    echo "<h3 style='color:blue;'>✅ DATABASE SETUP 100% COMPLETE!</h3>";
    echo "<p>You can now log in with:</p>";
    echo "<b>Patient:</b> John Doe / password123<br>";
    echo "<b>Doctor:</b> Dr. Smith / doctor123<br>";
    echo "<b>Admin:</b> Sarah Jenkins / admin123";

} catch(PDOException $e) {
    echo "<span style='color:red;'>Error: " . $e->getMessage() . "</span>";
}
?>