<?php
// If you have a session, you can retrieve the username like this:
session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyPetakom - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleprofile.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        /* You can paste your event form styles here */
        .content {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 10px;
            min-height: calc(100vh - 80px);
        }
        .event-form-container {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 480px;
            font-size: 13px;
        }
        .event-form-container h2 {
            text-align: center;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .event-form .row {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }
        .event-form .row.full { flex-direction: column; }
        .event-form .field { flex: 1; display: flex; flex-direction: column; }
        .event-form label { font-size: 12px; margin-bottom: 2px; }
        .event-form input,
        .event-form textarea,
        .event-form select {
            font-size: 12px;
            padding: 5px 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .event-form textarea { resize: vertical; height: 40px; }
        .event-form button {
            width: 100%;
            padding: 6px;
            background: #4CAF50;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .event-form button:hover { background: #43a047; }
        #map {
            height: 160px;
            width: 100%;
            border-radius: 6px;
            margin-bottom: 8px;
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
            <span onclick="toggleSubmenu(this)"><img src="usericon.png" class="icon"> Accounts ▾</span>
            <ul class="submenu">
                <li><a href="#">Profile</a></li>
                <li><a href="#">Edit Profile</a></li>
            </ul>
        </li>
        <li class="has-submenu">
            <span onclick="toggleSubmenu(this)"><img src="eventicon.png" class="icon"> Event ▾</span>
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
        <div class="event-form-container">
            <h2>Register Event</h2>
            <form class="event-form" action="insertEvent.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="field">
                        <label>Event Name</label>
                        <input type="text" name="event_name" required>
                    </div>
                    <div class="field">
                        <label>Event ID</label>
                         <input type="text" name="event_id" required>
                    </div>
                </div>
                <div class="row full">
                    <div class="field">
                        <label>Description</label>
                        <textarea name="event_description" required></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="field">
                        <label>Date</label>
                        <input type="date" name="event_date" required>
                    </div>
                    <div class="field">
                        <label>Time</label>
                        <input type="time" name="event_time" required>
                    </div>
                </div>
                <div class="row full">
                    <label>Choose Location</label>
                    <div id="map"></div>
                </div>
                <div class="row">
                    <div class="field">
                        <label>Latitude</label>
                        <input type="text" name="latitude" id="latitude" readonly>
                    </div>
                    <div class="field">
                        <label>Longitude</label>
                        <input type="text" name="longitude" id="longitude" readonly>
                    </div>
                </div>
                <div class="row full">
                    <div class="field">
                        <label>Approval Letter</label>
                        <input type="file" name="approval_letter">
                    </div>
                </div>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
</div>

<script>
function toggleSubmenu(element) {
    const parent = element.closest('.has-submenu');
    parent.classList.toggle('open');
}
</script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([3.0738, 101.5183], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([3.0738, 101.5183], { draggable: true }).addTo(map);

    function updateLatLng(lat, lng) {
        document.getElementById("latitude").value = lat.toFixed(6);
        document.getElementById("longitude").value = lng.toFixed(6);
    }

    marker.on('dragend', function (e) {
        const pos = marker.getLatLng();
        updateLatLng(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateLatLng(e.latlng.lat, e.latlng.lng);
    });

    updateLatLng(3.0738, 101.5183);
</script>

</body>
</html>
