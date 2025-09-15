<?php
include 'database.php';

// Insert Data
if (isset($_POST['submit']) && !isset($_GET['update'])) {
    $emp_id = $_POST['emp_id'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO emp (empid, name, department, salary) VALUES ('$emp_id', '$name', '$department', '$salary')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Record inserted successfully');
            window.location.href = 'index.php';
        </script>";
        exit;
    }
}

// Fetch data for update
if (isset($_GET['update'])) {
    $id = $_GET['update'];
    $sql = "SELECT * FROM emp WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}

// Update Data
if (isset($_GET['update']) && isset($_POST['submit'])) {
    $id = $_GET['update'];
    $emp_id = $_POST['emp_id'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    $sql = "UPDATE emp SET empid='$emp_id', name='$name', department='$department', salary='$salary' WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Record updated successfully');
            window.location.href = 'index.php';
        </script>";
        exit;
    }
}

// Delete Data
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM emp WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Record deleted successfully');
            window.location.href = 'index.php';
        </script>";
        exit;
    }
}

$sql = "SELECT * FROM emp";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>
</head>

<body>

    <h2>Employee Form</h2>

    <form method="POST" action="">
        <label>ID:</label>
        <input type="text" name="emp_id" value="<?php echo isset($_GET['update']) ? $row['empid'] : "" ?>" required><br><br>

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo isset($_GET['update']) ? $row['name'] : "" ?>" required><br><br>

        <label>Department:</label>
        <input type="text" name="department" value="<?php echo isset($_GET['update']) ? $row['department'] : "" ?>"
            required><br><br>

        <label>Salary:</label>
        <input type="number" name="salary" value="<?php echo isset($_GET['update']) ? $row['salary'] : "" ?>" step="0.01"
            required><br><br>

        <button type="submit" name="submit">Save</button>
    </form>

    <h2 style="margin-top:50px;">Employee Records</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Salary</th>
            <th colspan="2">Action</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['empid']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['salary']}</td>
                        <td> <a href='?update={$row['id']}' /> Update </td>
                        <td> <a href='?delete={$row['id']}' /> Delete </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }
        ?>
    </table>

</body>

</html>