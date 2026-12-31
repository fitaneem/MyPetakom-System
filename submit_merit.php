<?php
session_start();

$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "web_project";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$eventName = $_POST['event_name'];
$eventDate = $_POST['event_date'];
$advisorName = $_POST['advisor_name'];
$justification = $_POST['justification'];
$outcomes = $_POST['outcomes'];
$meritStatus = 'Pending';

// Handle file upload
$filePath = "";
if (!empty($_FILES['supportingDocs']['name'])) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $filePath = $targetDir . basename($_FILES["supportingDocs"]["name"]);
    move_uploaded_file($_FILES["supportingDocs"]["tmp_name"], $filePath);
}

$query = "INSERT INTO meritclaim (EventName, DateOfEvent, EventAdvisorName, MeritJustification, MeritLearnOutcome, MeritDoc, MeritStatus)
          VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sssssss", $eventName, $eventDate, $advisorName, $justification, $outcomes, $filePath, $meritStatus);

if ($stmt->execute()) {
    header("Location: merit_status.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
