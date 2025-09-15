<?php

include 'database.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    $sql = "INSERT INTO user (name, email, rollnumber, monumber) VALUES ('$name', '$email', '$roll', '$mobile')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Data inserted successfully');
            window.location.href='index.php';
        </script>";
    }
}

$sql = "SELECT * FROM user";
$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Info Form</title>
</head>

<body>

    <h2>Enter Student Details</h2>

    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Roll Number:</label>
        <input type="text" name="roll" required><br><br>

        <label>Mobile Number:</label>
        <input type="text" name="mobile" required><br><br>

        <button type="submit" name="submit">Submit</button>
    </form>

    <table border="1" style="margin-top:40px;">
        <thead>
            <th>Name</th>
            <th>Email</th>
            <th>Roll Number</th>
            <th>Mobile Number</th>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['email'] ?></td>
                    <td><?php echo $row['rollnumber'] ?></td>
                    <td><?php echo $row['monumber'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>

</html>