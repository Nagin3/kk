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

        for ($i = 1; $i <= 10; $i++) {
            $num = trim(string: $n);
            if (is_numeric($num)) {
                echo $num . " * " . $i . " = " . $num * $i . "<br>";
            }
        }
    }
    ?>

</body>

</html>