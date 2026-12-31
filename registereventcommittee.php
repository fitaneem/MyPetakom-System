<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "web_project";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch event list for dropdown
$events = [];
$eventQuery = "SELECT EventID, EventName FROM event";
$eventResult = $conn->query($eventQuery);
if ($eventResult && $eventResult->num_rows > 0) {
    while ($row = $eventResult->fetch_assoc()) {
        $events[] = $row;
    }
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $commiteeName = $_POST['committee_name'];  // match spelling: one "m"
    $commiteeRole = $_POST['committee_role'];

    // Prepare and bind (only two columns)
    $stmt = $conn->prepare("INSERT INTO committee (committeeName, committeeRole) VALUES (?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $commiteeName, $commiteeRole);

    if ($stmt->execute()) {
        header("Location: committee_success.php");
        exit();
    } else {
        echo "Error executing statement: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyPetakom - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleprofile.css">
    <style>
        .event-form-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            padding: 20px;
        }

        .event-form-box {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        .event-form-box h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .event-form label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }

        .event-form input,
        .event-form select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .event-form button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #28a745; 
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .event-form button:hover {
            background-color: #218838; 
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
            <h2>Welcome, <?php echo htmlspecialchars($username ?? 'User'); ?></h2>
        </div>

        <div class="content">
            <div class="event-form-wrapper">
                <div class="event-form-box">
                    <h2>Register Event Committee</h2>
                    <form class="event-form" action="" method="POST">
                        <label for="committee_name">Committee Name</label>
                        <input type="text" id="committee_name" name="committee_name" required />

                        <label for="committee_role">Committee Role</label>
                        <input type="text" id="committee_role" name="committee_role" required />

                        <label for="event_assigned">Event Assigned</label>
                        <select id="event_assigned" name="event_assigned" required>
                            <option value="">Select Event</option>
                            <?php foreach ($events as $event): ?>
                                <option value="<?php echo htmlspecialchars($event['EventID']); ?>">
                                    <?php echo htmlspecialchars($event['EventName']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Register Committee</button>
                    </form>
                </div>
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
