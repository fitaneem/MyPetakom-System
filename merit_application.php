<?php
session_start();
// Simulate a logged-in user (remove this line when integrating with real login)
$_SESSION['UserID'] = 'U123'; 
$username = 'EventAdvisor'; // Example only
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MyPetakom - Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styleprofile.css">
  <style>
    .form-container {
      background-color: #fff;
      padding: 25px;
      max-width: 450px;
      margin: 30px auto;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.08);
      font-size: 14px;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 20px;
    }
    label {
      font-weight: 600;
      display: block;
      margin-top: 12px;
    }
    input[type="text"],
    input[type="date"],
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
      font-size: 14px;
    }
    textarea {
      resize: vertical;
    }
    .submit-btn {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #28a745;
      color: #fff;
      font-size: 14px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .submit-btn:hover {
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

      <li><img src="meriticon.png" class="icon"> <strong>Merit</strong></li>
    </ul>
  </div>

  <div class="main">
    <div class="header">
      <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
    </div>

    <div class="form-container">
      <h2>Merit Application Form</h2>
      <form action="submit_merit.php" method="POST" enctype="multipart/form-data">
        <label for="event_name">Event Name:</label>
        <input type="text" id="event_name" name="event_name" required>

        <label for="event_date">Date of Event:</label>
        <input type="date" id="event_date" name="event_date" required>

        <label for="advisor_name">Event Advisor Name:</label>
        <input type="text" id="advisor_name" name="advisor_name" required>

        <label for="justification">Justification for Merit Application:</label>
        <textarea id="justification" name="justification" rows="4" required></textarea>

        <label for="outcomes">Expected Learning Outcomes:</label>
        <textarea id="outcomes" name="outcomes" rows="3" required></textarea>

        <label for="supportingDocs">Upload Supporting Documents:</label>
        <input type="file" id="supportingDocs" name="supportingDocs">

        <button type="submit" class="submit-btn">Submit Merit Application</button>
      </form>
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

