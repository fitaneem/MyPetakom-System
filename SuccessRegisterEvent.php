<?php
require_once "db.php";
require_once "phpqrcode/qrlib.php";

session_start();
$username = $_SESSION['username'] ?? 'Guest'; // Default if not logged in

if (!isset($_GET['event_id'])) {
    echo "No event ID provided.";
    exit;
}

$eventID = $_GET['event_id'];

// Fetch event details
$query = "SELECT * FROM event WHERE EventID = ?";
$stmt = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmt, "s", $eventID);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    echo "Event not found.";
    exit;
}

// Generate QR Code
$qrDir = "qrcodes/";
if (!file_exists($qrDir)) {
    mkdir($qrDir);
}
$qrText = "http://localhost/PROJECT-DRAFT/tasnim_web/viewEventDetails.php?event_id=" . urlencode($eventID);
$qrFile = $qrDir . $eventID . ".png";
QRcode::png($qrText, $qrFile, QR_ECLEVEL_L, 4);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyPetakom - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleprofile.css">
    <style>
        .content {
            padding: 30px 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: calc(100vh - 80px);
        }

        .success-box {
            text-align: center;
            background-color: #ffffff;
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
            font-family: 'Inter', sans-serif;
            margin-top: 40px;
        }

        .success-box h2 {
            color: #4CAF50;
            margin-bottom: 15px;
        }

        .success-box p {
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
        }

        .success-box img {
            margin-top: 15px;
            width: 200px;
            height: 200px;
        }

        .success-box a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .success-box a:hover {
            background-color: #45a049;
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
            <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
        </div>

        <div class="content">
            <div class="success-box">
                <h2>✅ Event Registered Successfully!</h2>
                <p><strong>Event Name:</strong> <?= htmlspecialchars($event['EventName']) ?></p>
                <p><strong>Event ID:</strong> <?= htmlspecialchars($event['EventID']) ?></p>
                <p>Scan or share this QR code to view event details:</p>
                <img src="<?= $qrFile ?>" alt="QR Code" />
                <br>
                <a href="viewevent.php">View All Events</a>
            </div>
        </div>
    </div>

    <script>
    function toggleSubmenu(element) {
        const parent = element.closest('.has-submenu');
        parent.classList.toggle('open');
    }
    </script>

</body>
</html>
