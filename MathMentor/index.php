<?php
require_once 'includes/functions.php';

// Handle Delete
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    if (delete_program($id)) {
        $msg = "Program deleted successfully.";
    } else {
        $msg = "Error deleting program.";
    }
}

// Handle Search
 $search_term = $_GET['search'] ?? '';
 $programs = get_programs($search_term);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MathMentor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary"><div class="container"><span class="navbar-brand mb-0 h1">MathMentor System</span></div></nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Tutoring Programs</h3>
        <a href="program_form.php" class="btn btn-success">Add New Program</a>
    </div>

    <!-- Search Form -->
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by Name, Tutor or Level..." value="<?= htmlspecialchars($search_term) ?>">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <?php if(isset($msg)): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Program Name</th>
                        <th>Tutor</th>
                        <th>Duration</th>
                        <th>Level</th>
                        <th>Enrolled</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($programs->num_rows > 0): ?>
                        <?php while($row = $programs->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['program_name']) ?></td>
                            <td><?= htmlspecialchars($row['tutor_name']) ?></td>
                            <td><?= $row['duration_weeks'] ?> Weeks</td>
                            <td><span class="badge bg-info text-dark"><?= $row['level'] ?></span></td>
                            <td><?= $row['enrolled_count'] ?></td>
                            <td>
                                <a href="enrol.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Enrol</a>
                                <a href="progress.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning text-white">Progress</a>
                                <a href="program_form.php?edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">No programs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>