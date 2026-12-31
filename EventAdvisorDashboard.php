<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "web_project";

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Placeholder username
$username = 'Student';

// Get event counts
$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM event");
$totalEvents = $totalQuery->fetch_assoc()['total'];

$upcomingQuery = $conn->query("SELECT COUNT(*) AS upcoming FROM event WHERE EventDate >= CURDATE()");
$upcomingEvents = $upcomingQuery->fetch_assoc()['upcoming'];

$cancelledQuery = $conn->query("SELECT COUNT(*) AS cancelled FROM event WHERE EventStatus = 'Cancelled'");
$cancelledEvents = $cancelledQuery->fetch_assoc()['cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MyPetakom - Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styleprofile.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .content-area {
      padding: 10px;
      font-size: 11px;
    }
    .dashboard-title {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 10px;
    }
    .card-container {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 15px;
    }
    .card {
      flex: 1;
      min-width: 100px;
      background: white;
      padding: 10px;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    .card-title {
      font-size: 11px;
      margin-bottom: 4px;
      color: #555;
    }
    .card-value {
      font-size: 18px;
      font-weight: bold;
      color: #333;
    }
    .chart-section, .table-section {
      background: white;
      padding: 10px;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      margin-bottom: 15px;
    }
    h3 {
      font-size: 12px;
      margin-bottom: 6px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 10px;
    }
    th, td {
      padding: 5px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }
    th {
      background: #f0f0f0;
    }
  </style>
</head>
<body class="event">

  <!-- Sidebar -->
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

  <!-- Main Content -->
  <div class="main">
    <div class="header">
      <h2 style="font-size: 20px;">Welcome, <?php echo htmlspecialchars($username); ?></h2>
    </div>

    <div class="content-area">
      <div class="dashboard-title">📊 Event Advisor Dashboard</div>

      <!-- Summary Cards -->
      <div class="card-container">
        <div class="card">
          <div class="card-title">Total Events</div>
          <div class="card-value"><?php echo $totalEvents; ?></div>
        </div>
        <div class="card">
          <div class="card-title">Upcoming Events</div>
          <div class="card-value"><?php echo $upcomingEvents; ?></div>
        </div>
        <div class="card">
          <div class="card-title">Cancelled Events</div>
          <div class="card-value"><?php echo $cancelledEvents; ?></div>
        </div>
      </div>

      <!-- Monthly Events Chart -->
      <div class="chart-section">
        <h3>📅 Events by Month</h3>
        <canvas id="monthlyEventsChart" height="60"></canvas>
      </div>

      <!-- Upcoming Events Table -->
      <div class="table-section">
        <h3>🗂️ Upcoming Events</h3>
        <table>
          <thead>
            <tr>
              <th>Event Name</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT EventName, EventDate, EventStatus FROM event WHERE EventDate >= CURDATE() ORDER BY EventDate ASC");
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['EventName']) . "</td>
                        <td>" . htmlspecialchars($row['EventDate']) . "</td>
                        <td>" . htmlspecialchars($row['EventStatus']) . "</td>
                      </tr>";
              }
            } else {
              echo "<tr><td colspan='3'>No upcoming events</td></tr>";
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

    const ctx = document.getElementById('monthlyEventsChart').getContext('2d');
    const chart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Events',
          data: [2, 4, 1, 3, 5, 6], // Optional: Replace with PHP-generated data if needed
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderRadius: 4
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          title: {
            display: true,
            text: 'Monthly Event Summary'
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        }
      }
    });
  </script>

</body>
</html>

<?php
$conn->close();
?>
