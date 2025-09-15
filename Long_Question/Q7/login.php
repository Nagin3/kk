<?php
session_start();
include 'database.php'; // connect to simple_login DB

if (isset($_POST['login'])) {
    $username = $_POST['username'];

    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['refreshCount'] = 0;
        $_SESSION['loginCount'] = 0;
        echo "
        <script>
            alert('Login Successful!');
            window.location.href='index.php';
        </script>";
        exit;
    } else {
        echo "
        <script>
            alert('Username not found!');
            window.location.href='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>
    <h2>Login</h2>

    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>

</html>