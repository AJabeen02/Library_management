<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "library_db";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("❌ Database Connection Failed: " . mysqli_connect_error());
}

// Optional: success message (comment pannalaam)
// echo "✅ Connected Successfully";

?>