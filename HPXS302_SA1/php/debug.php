<?php
require_once 'config.php';

// Let's manually check what the database actually has for John Doe
 $stmt = $pdo->prepare("SELECT name, password, LENGTH(password) as hash_length FROM Patient WHERE name = 'John Doe'");
 $stmt->execute();
 $user = $stmt->fetch();

if ($user) {
    echo "<h3>Found John Doe in Database</h3>";
    echo "<b>Name:</b> " . htmlspecialchars($user['name']) . "<br>";
    echo "<b>Hash in DB:</b> " . htmlspecialchars($user['password']) . "<br>";
    echo "<b>Hash Length:</b> " . $user['hash_length'] . " characters (Should be exactly 60)<br><br>";
    
    echo "<h4>Testing Password Verification:</h4>";
    $testPassword = "password123";
    if (password_verify($testPassword, $user['password'])) {
        echo "<span style='color:green;'>SUCCESS: 'password123' matches the hash in the database!</span>";
    } else {
        echo "<span style='color:red;'>FAILED: 'password123' does NOT match. The hash in the database is corrupted or truncated.</span>";
    }
} else {
    echo "<span style='color:red;'>ERROR: John Doe not found in the Patient table!</span>";
}
?>