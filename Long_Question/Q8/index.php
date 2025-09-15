<?php
session_start();
include "database.php";

$sql = "SELECT * FROM product";
$result = mysqli_query($conn, $sql);

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $_SESSION['cart'][$id]++;
    header("Location: index.php"); // refresh to avoid duplicate adds
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>

<body>
    <h2>Product List</h2>
    <table border="1">
        <thead>
            <th>Id</th>
            <th>Name</th>
            <th>Price</th>
            <th>Action</th>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['price'] ?></td>
                    <td><a href="index.php?add=<?php echo $row['id'] ?>">Add To Cart</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <br>
    <a href="cart.php"><button type="button">View Cart (<?php echo count($_SESSION['cart']); ?>)</button></a>
</body>

</html>