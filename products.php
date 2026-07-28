<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db.php';
?>

<?php include 'includes/db.php'; ?>

<header>
			<nav class="navbar" style="display:flex; justify-content:space-between; align-items:center; padding:10px 8%; background:#1b5e20; color:white;
										position:sticky; top:0; z-index:1000;">
										
			<img src="saicon.png" alt="logo" style="height:100px; width:100px;">
				<div class="logo" style="padding-right:350px;">SARAKI FARMS LTD.</div>

					<ul class="nav-links" style="display:flex; list-style:none;" id="navLinks">
						<li><a href="index.php">Home</a></li>
						<li><a href="services.php">Services</a></li>
						<li><a href="product.php">Products</a></li>
						<li><a href="about.php">About</a></li>
						<li><a href="contact.php">Contact</a></li>
					</ul>

			</nav>
		</header>

<h2>Available Fertilizers</h2>

<?php

$result=mysqli_query(
$conn,
"SELECT * FROM products"
);

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="product">

<img src="assets/images/<?=
$row['image']
?>">

<h3>
<?= $row['product_name'] ?>
</h3>

<p>
₦<?= $row['price'] ?>
</p>

<a href="cart.php?id=<?=
$row['id']
?>">
Add To Cart
</a>

</div>

<?php } ?>