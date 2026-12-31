<?php
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $eventId = $_POST['event_id'] ?? '';

    $eventId = trim($eventId);

    if (empty($eventId)) {
        echo "error: Missing EventID";
        exit;
    }

    // DELETE
    if ($action === 'delete') {
        $stmt = $link->prepare("DELETE FROM event WHERE EventID = ?");
        $stmt->bind_param("s", $eventId);

        if ($stmt->execute()) {
            echo "deleted";
        } else {
            echo "error: " . $stmt->error;
        }
        $stmt->close();
        exit;
    }

    // CANCEL
    if ($action === 'cancel') {
        $stmt = $link->prepare("UPDATE event SET EventStatus = 'Cancelled' WHERE EventID = ?");
        $stmt->bind_param("s", $eventId);

        if ($stmt->execute()) {
            echo "cancelled";
        } else {
            echo "error: " . $stmt->error;
        }
        $stmt->close();
        exit;
    }

    // POSTPONE
    if ($action === 'postpone') {
        $newDate = $_POST['new_date'] ?? '';
        if (empty($newDate)) {
            echo "error: Missing new date";
            exit;
        }

        $stmt = $link->prepare("UPDATE event SET EventStatus = 'Postponed', EventDate = ? WHERE EventID = ?");
        $stmt->bind_param("ss", $newDate, $eventId);

        if ($stmt->execute()) {
            echo "postponed";
        } else {
            echo "error: " . $stmt->error;
        }
        $stmt->close();
        exit;
    }

    echo "error: Unknown action";
    exit;
}
?>

