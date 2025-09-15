<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greatest of 3 Numbers</title>
</head>

<body>

    <h2>Find the Greatest Number</h2>

    <form method="POST" action="">
        <label>Enter First Number: </label>
        <input type="number" name="num1" required><br><br>

        <label>Enter Second Number: </label>
        <input type="number" name="num2" required><br><br>

        <label>Enter Third Number: </label>
        <input type="number" name="num3" required><br><br>

        <button type="submit" name="submit">Find Greatest</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $a = $_POST['num1'];
        $b = $_POST['num2'];
        $c = $_POST['num3'];

        $greatest = max($a, $b, $c);

        echo "<h3>The greatest number is: $greatest</h3>";
    }
    ?>

</body>

</html>