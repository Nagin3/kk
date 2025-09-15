<?php
session_start();
include "database.php";

// Clear Cart
if (isset($_POST['clearCart'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}

// Fetch products in cart
$cartItems = [];
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM product WHERE id IN ($ids)";
    $cartItems = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
</head>

<body>
    <h2>Your Cart</h2>

    <?php if (!empty($_SESSION['cart'])) { ?>
        <table border="1">
            <thead>
                <th>Id</th>
                <th>Name</th>
                <th>Price</th>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($cartItems)) { ?>
                    <tr>
                        <td><?php echo $row['id'] ?></td>
                        <td><?php echo $row['name'] ?></td>
                        <td><?php echo $row['price'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>Your cart is empty.</p>
    <?php } ?>

    <br>
    <a href="index.php"><button type="button">Back to Products</button></a>
    <br><br>
    <form method="post">
        <button type="submit" name="clearCart">Clear Cart</button>
    </form>
</body>

</html>