<?php
require_once 'db.php';

// --- Validation & Sanitization Functions ---
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validate_program($name, $duration) {
    $errors = [];
    if (empty($name)) {
        $errors[] = "Program name is required.";
    }
    if (!is_numeric($duration) || $duration <= 0) {
        $errors[] = "Duration must be a positive number.";
    }
    return $errors;
}

// --- CRUD Functions for Programs ---

// Add Program
function add_program($name, $desc, $tutor, $contact, $duration, $level) {
    global $conn;
    $sql = "INSERT INTO programs (program_name, description, tutor_name, tutor_contact, duration_weeks, level) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssds", $name, $desc, $tutor, $contact, $duration, $level);
    return $stmt->execute();
}

// Update Program
function update_program($id, $name, $desc, $tutor, $contact, $duration, $level) {
    global $conn;
    $sql = "UPDATE programs SET program_name=?, description=?, tutor_name=?, tutor_contact=?, duration_weeks=?, level=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdsi", $name, $desc, $tutor, $contact, $duration, $level, $id);
    return $stmt->execute();
}

// Delete Program
function delete_program($id) {
    global $conn;
    $sql = "DELETE FROM programs WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// Get All Programs (with Search/Filter capability)
function get_programs($search = '') {
    global $conn;
    $sql = "SELECT p.*, COUNT(e.id) as enrolled_count 
            FROM programs p 
            LEFT JOIN enrolments e ON p.id = e.program_id";
    
    if (!empty($search)) {
        $sql .= " WHERE p.program_name LIKE ? OR p.tutor_name LIKE ? OR p.level LIKE ?";
    }
    
    $sql .= " GROUP BY p.id ORDER BY p.id DESC";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($search)) {
        $search_param = "%" . $search . "%";
        $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    }
    
    $stmt->execute();
    return $stmt->get_result();
}

// Get Single Program
function get_program($id) {
    global $conn;
    $sql = "SELECT * FROM programs WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// --- Student & Enrolment Functions ---

function enrol_student($program_id, $name, $grade, $goal) {
    global $conn;
    
    // 1. Insert Student
    $sql_student = "INSERT INTO students (name, grade_level, learning_goal) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql_student);
    $stmt->bind_param("sss", $name, $grade, $goal);
    $stmt->execute();
    $student_id = $conn->insert_id;
    
    // 2. Create Enrolment
    $sql_enrol = "INSERT INTO enrolments (program_id, student_id) VALUES (?, ?)";
    $stmt2 = $conn->prepare($sql_enrol);
    $stmt2->bind_param("ii", $program_id, $student_id);
    return $stmt2->execute();
}

function get_enrolments_by_program($program_id) {
    global $conn;
    $sql = "SELECT e.id as enrolment_id, s.name, s.grade_level, s.learning_goal 
            FROM enrolments e 
            JOIN students s ON e.student_id = s.id 
            WHERE e.program_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    return $stmt->get_result();
}

// --- Progress Tracking Functions ---

function add_progress($enrolment_id, $status, $notes, $score) {
    global $conn;
    $sql = "INSERT INTO progress_tracking (enrolment_id, attendance_status, notes, score) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issd", $enrolment_id, $status, $notes, $score);
    return $stmt->execute();
}

function calculate_progress_percentage($enrolment_id) {
    global $conn;
    // Simple logic: Assume course has 10 sessions. Calculate % based on 'Present' attendance.
    // Or calculate average score. Let's calculate attendance percentage for this example.
    $total_sql = "SELECT COUNT(*) as total FROM progress_tracking WHERE enrolment_id = ?";
    $present_sql = "SELECT COUNT(*) as present FROM progress_tracking WHERE enrolment_id = ? AND attendance_status = 'Present'";
    
    $stmt = $conn->prepare($total_sql);
    $stmt->bind_param("i", $enrolment_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    
    $stmt2 = $conn->prepare($present_sql);
    $stmt2->bind_param("i", $enrolment_id);
    $stmt2->execute();
    $present = $stmt2->get_result()->fetch_assoc()['present'];
    
    if ($total == 0) return 0;
    return round(($present / $total) * 100);
}
?>