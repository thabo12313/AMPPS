<?php
// Database Connection
 $host = 'localhost';
 $user = 'root';      // Default XAMPP user
 $pass = 'mhlongo29';          // Default XAMPP password
 $dbname = 'MathMentorDB';

 $conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>