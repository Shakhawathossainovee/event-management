<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
}

$user_id = $_SESSION['user']['id'];
$event_id = $_GET['id'];

mysqli_query($conn,
    "INSERT INTO registrations (user_id,event_id)
     VALUES ('$user_id','$event_id')");

echo " Successfully Registered for the Event!";
echo "<br><a href='dashboard.php'>⬅ Back to Dashboard</a>";
?>