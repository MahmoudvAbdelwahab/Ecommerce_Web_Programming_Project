<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password=MD5('$pass')");
    if($res->num_rows > 0){
        $_SESSION['user'] = $email;
        header('Location: index.php');
        exit;
    } else {
        echo "Invalid credentials";
    }
}
?>
<form method="post">
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>
