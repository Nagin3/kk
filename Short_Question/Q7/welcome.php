<?php
// Set cookie
if (isset($_POST['username'])) {
    $username = $_POST['username'];
    setcookie('username', $username, time() + 360);
    header("Location: welcome.php");
    exit();
}

// Delete cookie
if (isset($_GET['delete'])) {
    setcookie('username', '', time() - 360);
    header("Location: welcome.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Welcome Page</h1>

    <?php
    if (isset($_COOKIE['username'])) {
        echo "<h2>Welcome, " . $_COOKIE['username'] . "!</h2>";
        echo '<a href="welcome.php?delete=true"> Delete Cookie</a>';
    } else {
        echo "<h2>No username strore in cookie !</h2>";
        echo '<a href="index1.php">Go to Index Page</a>';
    }
    ?>

</body>

</html>