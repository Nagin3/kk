<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Q2</title>
</head>

<body>

    <form method="POST" action="">
        <input type="text" name="val">
        <button name="submit" type="submit">Submit</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $n = $_POST['val'];
        $fact = 1;

        for ($i = 1; $i <= $n; $i++) {
            if (is_numeric($i)) {
                $fact *= $i;
            }
        }

        echo "Factorial of $n is $fact";
    }
    ?>

</body>

</html>