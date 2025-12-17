<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
}
?>

<h2>Admin Dashboard</h2>

<a href="add_event.php"> Add Event</a> |
<a href="../auth/logout.php"> Logout</a>

<hr>

<h3>All Events</h3>

<?php
$result = mysqli_query($conn, "SELECT * FROM events");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>
        <b>{$row['title']}</b> |
        Date: {$row['event_date']}
    </p>";
}
?>