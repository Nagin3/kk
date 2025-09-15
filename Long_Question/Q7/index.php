<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "
    <script>
        alert('Please login first!');
        window.location.href='login.php';
    </script>";
    exit;
}

// Initialize loginCount (only first login)
if (isset($_SESSION['loginCount'])) {
    $_SESSION['loginCount'] = 1;
}

// Each time dashboard loads → count refresh
$_SESSION['refreshCount']++;

// Reset counts
if (isset($_POST['reset'])) {
    $_SESSION['refreshCount'] = -1;
    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>

<body>
    <h2>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🎉</h2>

    <p>🔑 Login Count: <?php echo $_SESSION['loginCount']; ?></p>
    <p>🔄 Page Refresh Count: <?php echo $_SESSION['refreshCount']; ?></p>

    <form method="POST">
        <button type="submit" name="reset">Reset Counts</button>
    </form>

    <br>
    <a href="logout.php">Logout</a>
</body>

</html>