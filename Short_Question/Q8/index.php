<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fibonacci Series</title>
</head>

<body>

    <h2>Fibonacci Series Generator</h2>

    <form method="POST">
        <label>Enter the number of terms: </label>
        <input type="number" name="terms" required>
        <button type="submit" name="submit">Generate</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $n = $_POST['terms'];

        if ($n > 0) {
            $a = 0;
            $b = 1;

            echo "<h3>Fibonacci series up to $n terms:</h3>";
            echo $a . " " . $b . " ";

            for ($i = 3; $i <= $n; $i++) {
                $c = $a + $b;
                echo $c . " ";
                $a = $b;
                $b = $c;
            }
        }
    }
    ?>

</body>

</html>