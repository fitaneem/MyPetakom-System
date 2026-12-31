<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventID = $_POST['event_id'];
    $eventName = $_POST['event_name'];
    $description = $_POST['event_description'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // Handle file upload (approval letter)
    $approvalLetter = '';
    if (isset($_FILES['approval_letter']) && $_FILES['approval_letter']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $approvalLetter = basename($_FILES["approval_letter"]["name"]);
        move_uploaded_file($_FILES["approval_letter"]["tmp_name"], $targetDir . $approvalLetter);
    }

    // Insert into DB
    $stmt = mysqli_prepare($link, "INSERT INTO event (EventID, EventName, EventDescription, EventDate, EventTime, EventLatitude, EventLongitude, EventApprovalLetter) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $eventID, $eventName, $description, $date, $time, $latitude, $longitude, $approvalLetter);
    
    if (mysqli_stmt_execute($stmt)) {
        // Redirect to success page and pass the EventID via GET
        header("Location: SuccessRegisterEvent.php?event_id=" . urlencode($eventID));
        exit;
    } else {
        echo "Error inserting event.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
?>
