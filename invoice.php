<?php

include 'includes/db.php';

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM orders WHERE id='$id'"
);

$order = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>
<title>Invoice</title>
</head>

<body>

<h1>SARAKI FARMS LIMITED</h1>

<hr>

<h2>Invoice</h2>

<p>
Invoice Number:
<?= $order['invoice_no']; ?>
</p>

<p>
Tracking Code:
<?= $order['tracking_code']; ?>
</p>

<p>
Amount:
₦<?= number_format($order['total_amount']); ?>
</p>

<p>
Status:
<?= $order['status']; ?>
</p>

<p>
Date:
<?= $order['order_date']; ?>
</p>

<button onclick="window.print()">
Print Invoice
</button>

</body>
</html>