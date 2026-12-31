<?php
session_start();

$username = 'EventAdvisor';

$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "web_project";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT EventName, DATE_FORMAT(DateOfEvent, '%Y-%m-%d') AS DateOfEvent, MeritStatus FROM meritclaim";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MyPetakom - Merit Application Status</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styleprofile.css">
  <style>
    .status-container {
      max-width: 800px;
      margin: 40px auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border: 1px solid #ccc;
    }
    .status-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 24px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    th, td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #f9f9f9;
    }
    .status {
      padding: 6px 12px;
      border-radius: 15px;
      font-weight: bold;
      display: inline-block;
    }
    .approved {
      background-color: #2ecc71;
      color: white;
    }
    .pending {
      background-color: #f1c40f;
      color: white;
    }
    .rejected {
      background-color: #e74c3c;
      color: white;
    }
    .back-container {
      text-align: center;
      margin-top: 30px;
    }
    .back-button {
      padding: 10px 20px;
      border: 2px solid #e74c3c;
      color: #e74c3c;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s, color 0.3s;
    }
    .back-button:hover {
      background-color: #e74c3c;
      color: white;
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

    <div class="status-container">
      <h2>Merit Application Status</h2>
      <table>
        <thead>
          <tr>
            <th>Event Name</th>
            <th>Date of Event</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['EventName']); ?></td>
              <td><?php echo htmlspecialchars($row['DateOfEvent']); ?></td>
              <td>
                <span class="status <?php echo strtolower($row['MeritStatus']); ?>">
                  <?php echo htmlspecialchars($row['MeritStatus']); ?>
                </span>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

      <div class="back-container">
        <a href="merit_application.php" class="back-button">← Back to Merit Application</a>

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
