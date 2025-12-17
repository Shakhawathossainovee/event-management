<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
}

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $admin_id = $_SESSION['user']['id'];

    mysqli_query($conn,
        "INSERT INTO events (title,description,event_date,created_by)
         VALUES ('$title','$desc','$date','$admin_id')");

    echo " Event Added Successfully!";
}
?>

<h2>Add Event</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Event Title" required><br>
    <textarea name="description" placeholder="Description" required></textarea><br>
    <input type="date" name="date" required><br>
    <button name="add">Add Event</button>
</form>

<br>
<a href="dashboard.php"> Back</a>