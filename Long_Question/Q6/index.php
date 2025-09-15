<?php
include 'database.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];
    
    $sql = "INSERT INTO feedback (name, email, feedback) VALUES ('$name', '$email', '$feedback')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
            <script>
                alert('Feedback submitted successfully.');
                window.location.href = '';
            </script>
        ";
    }
}

$sql = "SELECT * FROM feedback";
$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Feedback Form</title>
</head>

<body>

    <h2>Student Feedback Form</h2>

    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Feedback:</label><br>
        <textarea name="feedback" rows="5" cols="30" required></textarea><br><br>

        <button type="submit" name="submit">Submit</button>
    </form>

    <h2 style="margin-top: 40px;">All Feedback</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Feedback</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['feedback']) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No feedback available</td></tr>";
        }
        ?>
    </table>

</body>
</html>
