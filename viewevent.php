<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["UserID"])) {
    header("Location: index.php");
    exit;
}

$userid = $_SESSION["UserID"];

// Get username from DB
$sql = "SELECT UserName FROM user WHERE UserID = ?";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "s", $userid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $username);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

// Fetch all events
$query = "SELECT * FROM event";
$result = mysqli_query($link, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyPetakom - View Events</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleprofile.css">
    <style>
        .content { padding: 20px; }
        h2 { margin-bottom: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover { background-color: #f9f9f9; }

        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            margin: 2px;
        }
        .btn-update { background-color: #2196F3; color: white; text-decoration: none; }
        .btn-delete { background-color: #f44336; color: white; }
        .btn-postpone { background-color: #ff9800; color: white; }
        .btn-cancel { background-color: #9e9e9e; color: white; }

        .status-approved { color: green; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
        .status-cancelled { color: red; font-weight: bold; }
        .status-postponed { color: #ff5722; font-weight: bold; }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 300px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .modal-input {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>
</head>
<body class="event">

<div class="sidebar">
    <div class="logo-title">
        <img src="logopetakom.png" alt="Logo" class="logo-img">
        <h2>MyPetakom</h2>
    </div>
    <ul>
        <li><img src="homeicon.png" class="icon"> Dashboard</li>
        <li class="has-submenu">
            <span onclick="toggleSubmenu(this)">
                <img src="usericon.png" class="icon"> Accounts ▾
            </span>
            <ul class="submenu">
                <li><a href="#">Profile</a></li>
                <li><a href="#">Edit Profile</a></li>
            </ul>
        </li>
        <li class="has-submenu">
            <span onclick="toggleSubmenu(this)">
                <img src="eventicon.png" class="icon"> Event ▾
            </span>
            <ul class="submenu">
                <li><a href="createEvent.php">Create Event</a></li>
                <li><a href="viewevent.php">View Event</a></li>
                <li><a href="registereventcommittee.php">Register Event Committee</a></li>
            </ul>
        </li>
        <li><img src="meriticon.png" class="icon"> Merit</li>
    </ul>
</div>

<div class="main">
    <div class="header">
        <h2>Welcome, <?= htmlspecialchars($username) ?></h2>
    </div>

    <div class="content">
        <h2>All Registered Events</h2>
        <table>
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Geolocation</th>
                    <th>Status</th>
                    <th>Approval Letter</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['EventName']) ?></td>
                            <td><?= date("Y-m-d", strtotime($row['EventDate'])) ?></td>
                            <td><a href="https://maps.google.com/?q=<?= $row['EventLatitude'] ?>,<?= $row['EventLongitude'] ?>" target="_blank">View Map</a></td>
                            <td><span class="status-<?= strtolower($row['EventStatus']) ?>"><?= htmlspecialchars($row['EventStatus']) ?></span></td>
                            <td>
                                <?php if (!empty($row['EventApprovalLetter'])): ?>
                                    <a href="uploads/<?= htmlspecialchars($row['EventApprovalLetter']) ?>" download>Download</a>
                                <?php else: ?>
                                    <a href="#">Upload</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="createEvent.php?edit=<?= $row['EventID'] ?>" class="btn btn-update">Update</a>
                                <button class="btn btn-delete" data-event-id="<?= $row['EventID'] ?>">Delete</button>
                                <button class="btn btn-postpone" data-event-id="<?= $row['EventID'] ?>">Postpone</button>
                                <button class="btn btn-cancel" data-event-id="<?= $row['EventID'] ?>">Cancel</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No events found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Postpone Modal -->
<div id="postponeModal" class="modal-overlay">
    <div class="modal-content">
        <h3>Postpone Event</h3>
        <label for="newDate">New Date:</label>
        <input type="date" id="newDate" class="modal-input" />
        <div class="modal-buttons">
            <button onclick="submitPostpone()" class="btn btn-update">Submit</button>
            <button onclick="closePostpone()" class="btn btn-cancel">Cancel</button>
        </div>
    </div>
</div>

<script>
function toggleSubmenu(element) {
    element.closest('.has-submenu').classList.toggle('open');
}

let selectedRow = null;
let selectedEventId = null;

document.querySelectorAll('.btn-postpone').forEach(button => {
    button.addEventListener('click', function () {
        selectedRow = this.closest('tr');
        selectedEventId = this.getAttribute('data-event-id');
        document.getElementById('postponeModal').style.display = 'flex';
    });
});

function closePostpone() {
    document.getElementById('postponeModal').style.display = 'none';
    document.getElementById('newDate').value = "";
}

function submitPostpone() {
    const newDate = document.getElementById('newDate').value;
    if (!newDate) {
        alert("Please select a new date.");
        return;
    }

    fetch('eventAction.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=postpone&event_id=${selectedEventId}&new_date=${newDate}`
    })
    .then(res => res.text())
    .then(response => {
        if (response.trim() === 'postponed') {
            selectedRow.cells[1].innerText = newDate;
            selectedRow.cells[3].innerHTML = '<span class="status-postponed">Postponed</span>';
            closePostpone();
            alert("Event postponed.");
        } else {
            alert("Failed to postpone.");
        }
    });
}

document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function () {
        const eventId = this.getAttribute('data-event-id');
        const row = this.closest('tr');

        if (confirm("Are you sure you want to delete this event?")) {
            fetch('eventAction.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=delete&event_id=${eventId}`
            })
            .then(res => res.text())
            .then(response => {
                if (response.trim() === 'deleted') {
                    row.remove();
                } else {
                    alert("Failed to delete event.");
                }
            });
        }
    });
});

document.querySelectorAll('.btn-cancel').forEach(button => {
    button.addEventListener('click', function () {
        const eventId = this.getAttribute('data-event-id');
        const row = this.closest('tr');

        fetch('eventAction.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=cancel&event_id=${eventId}`
        })
        .then(res => res.text())
        .then(response => {
            if (response.trim() === 'cancelled') {
                row.cells[3].innerHTML = '<span class="status-cancelled">Cancelled</span>';
                alert("Event cancelled.");
            } else {
                alert("Failed to cancel event.");
            }
        });
    });
});

</script>

</body>
</html>
