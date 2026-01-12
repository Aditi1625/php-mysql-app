<?php
include "db.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        echo "Login successful";
    } else {
        echo "Invalid credentials";
    }
}
?>

<form method="POST">
    <input type="text" name="username" required />
    <input type="password" name="password" required />
    <button name="login">Login</button>
</form>
