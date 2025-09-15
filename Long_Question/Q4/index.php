<?php
session_start();
if (!isset($_SESSION['email'])) {
    echo "
        <script>
            alert('Please login to access dashboard');
            window.location.href = 'login.php';
        </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h2>Welcome, <?php echo $_SESSION['email']; ?> 🎉</h2>
    <a href="logout.php">Logout</a>
</body>

</html>