<?php

include 'database.php';

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO product (product_id, name, price, quantity) VALUES ('$product_id', '$name', '$price', '$quantity')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "
        <script>
            alert('Product added successfully');
            window.location.href='index.php';
        </script>";
    }
}

$sql = "SELECT * FROM product";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
</head>

<body>

    <h2>Add New Product</h2>

    <form method="POST" action="">
        <label>Product ID:</label>
        <input type="text" name="product_id" required><br><br>

        <label>Product Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" required><br><br>

        <label>Quantity:</label>
        <input type="number" name="quantity" required><br><br>

        <button type="submit" name="submit">Add Product</button>
    </form>

    <table border="1" style="margin-top:40px;">
        <thead>
            <th>Product ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['product_id'] ?></td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['price'] ?></td>
                    <td><?php echo $row['quantity'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>

</html>
