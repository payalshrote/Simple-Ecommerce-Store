<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>ShopEasy - Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">

<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>

<a href="cart.php">🛒 Cart</a>

<a href="logout.php">Logout</a>

</div>

<h1 align="center">Our Products</h1>

<div class="products">

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>" width="180" height="180">

<h3><?php echo $row['name']; ?></h3>

<p><?php echo $row['description']; ?></p>

<h2>₹ <?php echo $row['price']; ?></h2>

<form action="cart.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<input
type="hidden"
name="name"
value="<?php echo $row['name']; ?>">

<input
type="hidden"
name="price"
value="<?php echo $row['price']; ?>">

<button
type="submit"
name="cart">
Add To Cart
</button>

</form>

</div>

<?php
}
?>

</div>

</body>
</html>