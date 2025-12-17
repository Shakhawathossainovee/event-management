<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
}
?>

<h2>User Dashboard</h2>

<a href="../auth/logout.php">🚪 Logout</a>

<hr>

<h3>Available Events</h3>

<?php
$result = mysqli_query($conn, "SELECT * FROM events");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>
        <b>{$row['title']}</b> |
        {$row['event_date']}
        <a href='register_event.php?id={$row['id']}'> Register</a>
    </p>";
}
?>