<?php
require_once 'includes/functions.php';

 $is_edit = false;
 $program = [
    'program_name' => '', 'description' => '', 'tutor_name' => '', 
    'tutor_contact' => '', 'duration_weeks' => '', 'level' => 'Beginner'
];

// Load data if editing
if (isset($_GET['edit_id'])) {
    $is_edit = true;
    $program = get_program((int)$_GET['edit_id']);
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize Inputs
    $name = sanitize_input($_POST['program_name']);
    $desc = sanitize_input($_POST['description']);
    $tutor = sanitize_input($_POST['tutor_name']);
    $contact = sanitize_input($_POST['tutor_contact']);
    $duration = (int)$_POST['duration_weeks'];
    $level = sanitize_input($_POST['level']);

    // Validation
    $errors = validate_program($name, $duration);

    if (empty($errors)) {
        if ($is_edit && isset($_POST['id'])) {
            // Update
            update_program($_POST['id'], $name, $desc, $tutor, $contact, $duration, $level);
            header("Location: index.php?msg=Updated");
        } else {
            // Add
            add_program($name, $desc, $tutor, $contact, $duration, $level);
            header("Location: index.php?msg=Added");
        }
    } else {
        foreach($errors as $err) echo "<div class='alert alert-danger'>$err</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $is_edit ? 'Edit' : 'Add' ?> Program</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2><?= $is_edit ? 'Edit Program' : 'Add New Program' ?></h2>
    
    <form method="POST" class="card p-4 shadow-sm">
        <?php if($is_edit): ?>
            <input type="hidden" name="id" value="<?= $program['id'] ?>">
        <?php endif; ?>
        
        <div class="mb-3">
            <label>Program Name</label>
            <input type="text" name="program_name" class="form-control" value="<?= $program['program_name'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= $program['description'] ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tutor Name</label>
                <input type="text" name="tutor_name" class="form-control" value="<?= $program['tutor_name'] ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Contact Details</label>
                <input type="text" name="tutor_contact" class="form-control" value="<?= $program['tutor_contact'] ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Duration (Weeks)</label>
                <input type="number" name="duration_weeks" class="form-control" value="<?= $program['duration_weeks'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Level</label>
                <select name="level" class="form-control">
                    <option <?= $program['level']=='Beginner'?'selected':'' ?>>Beginner</option>
                    <option <?= $program['level']=='Intermediate'?'selected':'' ?>>Intermediate</option>
                    <option <?= $program['level']=='Advanced'?'selected':'' ?>>Advanced</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Save Program</button>
        <a href="index.php" class="btn btn-link w-100 text-center">Cancel</a>
    </form>
</body>
</html>