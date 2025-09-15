<?php

include 'database.php';

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO employee (id, name, department, salary) VALUES ('$id', '$name', '$department', '$salary')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Employee data inserted successfully');
            window.location.href='index.php';
        </script>";
    }
}

$sql = "SELECT * FROM employee";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Info Form</title>
</head>
<body>

    <h2>Enter Employee Details</h2>

    <form method="POST" action="">
        <label>ID:</label>
        <input type="text" name="id" required><br><br>

        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Department:</label>
        <input type="text" name="department" required><br><br>

        <label>Salary:</label>
        <input type="number" name="salary" required><br><br>

        <button type="submit" name="submit">Submit</button>
    </form>

    <table border="1" style="margin-top:40px;">
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Salary</th>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['department'] ?></td>
                    <td><?php echo $row['salary'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>
