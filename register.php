<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $conn->query("INSERT INTO users (email,password) VALUES ('$email',MD5('$pass'))");
    echo "Registered. <a href='login.php'>Login</a>";
}
?>
<form method="post">
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Register</button>
</form>
