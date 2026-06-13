<?php
// Question 2: Music Production Tracker
// Uses Multidimensional Arrays and File Handling

session_start();

// 1. FILE HANDLING: Define the file name for saving data
 $data_file = 'projects_data.json';

// 2. MULTIDIMENSIONAL ARRAY: Load existing data or initialize empty array
if (file_exists($data_file)) {
    $json_content = file_get_contents($data_file);
    $projects = json_decode($json_content, true); // true converts to array
    if (!$projects) {
        $projects = []; // Reset if file is corrupt
    }
} else {
    $projects = [];
}

// 3. USER INPUT & ERROR HANDLING
 $message = "";
 $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // A. Handle New Project Submission
    if (isset($_POST['add_project'])) {
        $name = trim($_POST['name']);
        $total = (int)$_POST['total_tracks'];
        $recorded = (int)$_POST['recorded_tracks'];
        $hours_spent = (float)$_POST['hours_spent'];
        $target = (float)$_POST['target_hours'];

        // Validation
        if (empty($name)) {
            $error = "Project name cannot be empty.";
        } elseif ($total <= 0 || $recorded < 0) {
            $error = "Track numbers must be positive valid numbers.";
        } elseif ($recorded > $total) {
            $error = "Recorded tracks cannot exceed total tracks.";
        } else {
            // Store in Multidimensional Array Structure
            $new_project = [
                'project_name' => $name,
                'total_tracks' => $total,
                'recorded_tracks' => $recorded,
                'hours_spent' => $hours_spent,
                'target_hours' => $target,
                'date_added' => date('Y-m-d H:i:s')
            ];

            array_push($projects, $new_project);

            // Save to File (File Handling)
            file_put_contents($data_file, json_encode($projects, JSON_PRETTY_PRINT));
            $message = "Project added successfully!";
        }
    }

    // B. Handle Clear Data Request
    if (isset($_POST['clear_data'])) {
        $projects = [];
        if (file_exists($data_file)) {
            unlink($data_file); // Delete file
        }
        $message = "All data cleared.";
    }
}

// 4. FUNCTIONS: Calculations and String Formatting

function calc_average_time($hours, $tracks) {
    if ($tracks <= 0) return 0;
    return round($hours / $tracks, 2);
}

function calc_speed_required($remaining_hours, $remaining_tracks) {
    if ($remaining_tracks <= 0) return 0; // Avoid division by zero
    return round($remaining_hours / $remaining_tracks, 2);
}

function format_status($project) {
    $remaining_tracks = $project['total_tracks'] - $project['recorded_tracks'];
    if ($remaining_tracks <= 0) {
        return "<span class='badge bg-success'>Completed</span>";
    }
    return "<span class='badge bg-warning text-dark'>In Progress</span>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Q2: Music Production Tracker</title>
    <!-- Simple CSS for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Music Production Tracker</h1>
        <a href="../MathMentor/index.php" class="btn btn-outline-secondary">Back to Q1</a>
    </div>

    <div class="row">
        <!-- Left Column: Input Forms -->
        <div class="col-md-4">
            <!-- Add Project Form -->
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">Add New Project</div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-2">
                            <label>Album/Project Name</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g., Summer Hits 2026">
                        </div>
                        <div class="mb-2">
                            <label>Total Tracks Planned</label>
                            <input type="number" name="total_tracks" class="form-control" required min="1">
                        </div>
                        <div class="mb-2">
                            <label>Tracks Already Recorded</label>
                            <input type="number" name="recorded_tracks" class="form-control" required min="0">
                        </div>
                        <div class="mb-2">
                            <label>Studio Hours Spent</label>
                            <input type="number" step="0.1" name="hours_spent" class="form-control" required min="0">
                        </div>
                        <div class="mb-2">
                            <label>Target Hours (Deadline)</label>
                            <input type="number" step="0.1" name="target_hours" class="form-control" required min="0">
                        </div>
                        <button type="submit" name="add_project" class="btn btn-primary w-100">Calculate & Save</button>
                    </form>
                </div>
            </div>

            <!-- File Handling Form -->
            <div class="card">
                <div class="card-header bg-secondary text-white">Data Management</div>
                <div class="card-body">
                    <p class="small">Data is automatically saved to <code>projects_data.json</code>.</p>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete all history?')">
                        <button type="submit" name="clear_data" class="btn btn-danger w-100">Clear All Data</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Project List (Multidimensional Array Display) -->
        <div class="col-md-8">
            <h4>Historical Project Data</h4>
            <?php if (empty($projects)): ?>
                <div class="alert alert-info">No projects found. Add one to get started.</div>
            <?php else: ?>
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Project Name</th>
                            <th>Progress</th>
                            <th>Avg Time/Track</th>
                            <th>Speed Required</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $proj): 
                            // Perform Calculations
                            $avg_time = calc_average_time($proj['hours_spent'], $proj['recorded_tracks']);
                            
                            $remaining_tracks = $proj['total_tracks'] - $proj['recorded_tracks'];
                            $remaining_hours = $proj['target_hours'] - $proj['hours_spent'];
                            
                            $speed_needed = calc_speed_required($remaining_hours, $remaining_tracks);
                            $status_badge = format_status($proj);
                        ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($proj['project_name']); ?></strong><br>
                                <small class="text-muted">Added: <?php echo $proj['date_added']; ?></small>
                            </td>
                            <td>
                                <?php echo $proj['recorded_tracks']; ?> / <?php echo $proj['total_tracks']; ?> tracks
                            </td>
                            <td><?php echo $avg_time; ?> hrs</td>
                            <td>
                                <?php 
                                if ($remaining_tracks > 0) {
                                    echo $speed_needed . " hrs/track";
                                } else {
                                    echo "<span class='text-success'>Done</span>";
                                }
                                ?>
                            </td>
                            <td><?php echo $status_badge; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>