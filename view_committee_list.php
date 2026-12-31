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

$sql = "SELECT * FROM committee";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Committee Members - MyPetakom</title>
    <link rel="stylesheet" href="styleprofile.css">
    <style>
        .committee-table-wrapper {
            margin: 50px auto;
            width: 85%;
        }

        .committee-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 16px;
        }

        .committee-table th,
        .committee-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .committee-table th {
            background-color: #28a745;
            color: white;
        }

        .committee-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .committee-table tr:hover {
            background-color: #f9f9f9;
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
                    <li><a href="view_committee_list.php">View Committee Members</a></li>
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
            <div class="committee-table-wrapper">
                <h2>Registered Committee Members</h2>
                <table class="committee-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Committee Name</th>
                            <th>Committee Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['UserID'] ?? '-') . "</td>";
                                echo "<td>" . htmlspecialchars($row['committeeName']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['committeeRole']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No committee members found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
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

<?php $conn->close(); ?>


