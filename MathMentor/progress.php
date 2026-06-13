<?php
require_once 'includes/functions.php';

if (!isset($_GET['id'])) die("Program ID missing.");
 $program_id = (int)$_GET['id'];
 $program = get_program($program_id);

// Handle Progress Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enrolment_id'])) {
    $enrol_id = (int)$_POST['enrolment_id'];
    $status = sanitize_input($_POST['status']);
    $notes = sanitize_input($_POST['notes']);
    $score = (float)$_POST['score'];
    
    add_progress($enrol_id, $status, $notes, $score);
    $msg = "Progress updated.";
}

 $students = get_enrolments_by_program($program_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Track Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .progress { height: 25px; }
    </style>
</head>
<body class="container mt-5">
    <a href="index.php" class="btn btn-secondary mb-3">&laquo; Back</a>
    <h2>Progress: <?= htmlspecialchars($program['program_name']) ?></h2>

    <?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student</th>
                <th>Grade</th>
                <th>Mastery Progress</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($s = $students->fetch_assoc()): 
                $percentage = calculate_progress_percentage($s['enrolment_id']);
            ?>
            <tr>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['grade_level']) ?></td>
                <td>
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percentage ?>%">
                            <?= $percentage ?>%
                        </div>
                    </div>
                </td>
                <td>
                    <!-- Simple Form to Add Progress Note -->
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal<?= $s['enrolment_id'] ?>">
                        Add Record
                    </button>
                </td>
            </tr>

            <!-- Modal for Adding Progress -->
            <div class="modal fade" id="modal<?= $s['enrolment_id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Update Progress for <?= $s['name'] ?></h5></div>
                        <div class="modal-body">
                            <form method="POST">
                                <input type="hidden" name="enrolment_id" value="<?= $s['enrolment_id'] ?>">
                                <div class="mb-2">
                                    <label>Attendance</label>
                                    <select name="status" class="form-control">
                                        <option>Present</option>
                                        <option>Absent</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label>Score (Test/Assignment)</label>
                                    <input type="number" name="score" class="form-control" placeholder="e.g., 85">
                                </div>
                                <div class="mb-2">
                                    <label>Notes</label>
                                    <textarea name="notes" class="form-control"></textarea>
                                </div>
                                <button class="btn btn-success">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>