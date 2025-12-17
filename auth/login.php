<?php
session_start();
include("../config/db.php");

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user;

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
                exit;
            } else {
                header("Location: ../user/dashboard.php");
                exit;
            }

        } else {
            echo "❌ Wrong Password";
        }

    } else {
        echo "❌ User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h3>Login</h3>

<form method="POST">
    <input type="email" name="email" required><br>
    <input type="password" name="password" required><br>
    <button name="login">Login</button>
</form>

</body>
</html>
