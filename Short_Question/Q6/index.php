<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vowel & Consonant Counter</title>
</head>

<body>

    <h2>Count Vowels and Consonants</h2>

    <form method="POST" action="">
        <label>Enter a string: </label>
        <input type="text" name="text" required>
        <button type="submit" name="submit">Count</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $str = strtolower($_POST['text']);  // convert to lowercase
        $vowels = 0;
        $consonants = 0;

        for ($i = 0; $i < strlen($str); $i++) {
            if ($str[$i] == 'a' || $str[$i] == 'e' || $str[$i] == 'i' || $str[$i] == 'o' || $str[$i] == 'u') {
                $vowels++;
            } else if (($str[$i] >= 'a' && $str[$i] <= 'z')) {
                $consonants++;
            }
        }

        echo "<h3>Input String: $str</h3>";
        echo "<p>Vowels: $vowels</p>";
        echo "<p>Consonants: $consonants</p>";
    }
    ?>

</body>

</html>