<?php
// join.php
// Receives the "Join the Crew" form via POST and stores it in MySQL

require "db_connect.php";

// Only process actual POST submissions (proves POST method is being used)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: join.html");
    exit;
}

// Collect and sanitise incoming form data
$fullname = trim($_POST["fullname"] ?? "");
$email    = trim($_POST["email"] ?? "");
$style    = trim($_POST["style"] ?? "");
$artist   = trim($_POST["artist"] ?? "no");
$smsAlerts = isset($_POST["news"]) ? 1 : 0;

// Server-side validation (backs up the client-side JS validation)
$errors = [];
if ($fullname === "") {
    $errors[] = "Full name is required.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}

if (!empty($errors)) {
    echo "<h2>There were problems with your submission:</h2><ul>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul><a href='join.html'>Go back</a>";
    exit;
}

// Insert into the database using a prepared statement (MySQLi)
$stmt = $conn->prepare(
    "INSERT INTO signups (full_name, email, style_preference, is_artist, sms_alerts) VALUES (?, ?, ?, ?, ?)"
);

if ($stmt === false) {
    die("SQL prepare failed: " . $conn->error . " (connected to database: " . $dbname . ")");
}

$stmt->bind_param("ssssi", $fullname, $email, $style, $artist, $smsAlerts);

if ($stmt->execute()) {
    echo "<!DOCTYPE html><html><head><title>Welcome | Drilla Kenya</title>";
    echo "<link rel='stylesheet' href='style.css'></head><body>";
    echo "<main class='container' style='text-align:center;'>";
    echo "<h1>WELCOME TO THE CREW, " . htmlspecialchars(strtoupper($fullname)) . "!</h1>";
    echo "<p>Your application has been received via POST and saved to the database.</p>";
    echo "<p><b>Email on file:</b> " . htmlspecialchars($email) . "</p>";
    echo "<a class='btn btn-primary' href='members.php'>View All Crew Members</a>";
    echo "</main></body></html>";
} else {
    echo "Something went wrong: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();