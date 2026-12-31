<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyPetakom - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleprofile.css">
    <style>
    .success-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 150px; 
    }

    .success-box {
        background-color: #f4f4f4;
        padding: 40px 60px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .success-message {
        font-size: 20px;
        font-weight: 600;
        color: #000000;
        margin-bottom: 30px;
    }

    .success-buttons a {
        text-decoration: none;
        padding: 10px 20px;
        margin: 0 10px;
        border-radius: 6px;
        background-color: #27ae60;
        color: white;
        font-weight: 600;
    }

    .success-buttons a:hover {
        background-color: #2ecc71;
    }
</style>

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
            <h2>Welcome, <?php echo htmlspecialchars($username ?? "Event Advisor") ?></h2>
        </div>

        <div class="success-wrapper">
            <div class="success-box">
                <div class="success-message">Event Committee has been successfully registered.</div>
                <div class="success-buttons">
    <a href="view_committee_list.php">View All Committee Members</a>
    <a href="registereventcommittee.php">Back to Register Committee</a>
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
