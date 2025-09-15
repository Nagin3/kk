<?php
$even = [];
$odd = [];

if (isset($_POST['submit'])) {
    $val = $_POST['val'];
    $arr = explode(",", $val);
    $n = count($arr);

    for ($i = 0; $i < $n; $i++) {
        $num = trim($arr[$i]); // remove spaces
        if (is_numeric($num)) {
            if ($num % 2 == 0) {
                $even[] = $num;
            } else {
                $odd[] = $num;
            }
        }
    }
}
?>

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

    <p><?php echo !empty($even) ? implode(",", $even) : "No Even Element" ?></p>
    <p><?php echo !empty($odd) ? implode(",", $odd) : "No Odd Element" ?></p>

</body>

</html>