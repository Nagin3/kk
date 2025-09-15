<?php
if (isset($_POST['submit'])) {
    $str = $_POST['rev'];
    $rev = strrev($str);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Q1</title>
</head>

<body>
    <form method="POST">
        <input type="text" name="rev" id="">
        <button name="submit" type="submit">Reverse</button>
    </form>

    <p><?php echo $rev ?></p>
</body>