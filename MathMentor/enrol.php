<?php
require_once 'includes/functions.php';

if (!isset($_GET['id'])) die("Program ID missing.");
 $program_id = (int)$_GET['id'];
 $program = get_program($program_id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $s_name = sanitize_input($_POST['student_name']);
    $grade = sanitize_input($_POST['grade']);
    $goal = sanitize_input($_POST['goal']);

    if (!empty($s_name) && !empty($grade)) {
        enrol_student($program_id, $s_name, $grade, $goal);
        $success = "Student enrolled successfully!";
    } else {
        $error = "Name and Grade are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Enrol Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <a href="index.php" class="btn btn-secondary mb-3">&laquo; Back</a>
    <h2>Enrol in: <?= htmlspecialchars($program['program_name']) ?></h2>
    
    <div class="card p-4 col-md-6">
        <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Student Name</label>
                <input type="text" name="student_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Grade Level</label>
                <input type="text" name="grade" class="form-control" placeholder="e.g., Grade 10" required>
            </div>
            <div class="mb-3">
                <label>Learning Goal</label>
                <textarea name="goal" class="form-control"></textarea>
            </div>
            <button class="btn btn-success">Confirm Enrolment</button>
        </form>
    </div>
</body>
</html>