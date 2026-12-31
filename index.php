<?php
// Demo entry point. Login was built by another team member and is not in this
// repository, so this page starts a session as the sample Event Advisor.
session_start();
$_SESSION['UserID'] = 'U123';
$_SESSION['username'] = 'Event Advisor';
header("Location: EventAdvisorDashboard.php");
exit;
