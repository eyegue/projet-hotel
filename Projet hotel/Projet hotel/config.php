<?php
$servername = "localhost";
$username = "root";
$password = "";
$databaseCandidates = ["hotelmanagementdb", "projet_dev"];

$conn = null;
$lastError = "Unknown database connection error.";

foreach ($databaseCandidates as $dbname) {
    $candidate = @new mysqli($servername, $username, $password, $dbname);

    if (!$candidate->connect_error) {
        $candidate->set_charset("utf8mb4");
        $conn = $candidate;
        break;
    }

    $lastError = $candidate->connect_error;
}

if ($conn === null) {
    die("Connection failed: " . $lastError);
}
?>
