<?php

session_start();

include 'includes/db.php';
include 'includes/functions.php';

$customer_id = $_SESSION['customer_id'];

$total_amount = $_SESSION['cart_total'];

$tracking_code = generateTracking();

$invoice_no = generateInvoice();

$status = "Processing";

$sql = "INSERT INTO orders
(
customer_id,
tracking_code,
invoice_no,
total_amount,
status
)
VALUES
(
'$customer_id',
'$tracking_code',
'$invoice_no',
'$total_amount',
'$status'
)";

mysqli_query($conn,$sql);

$order_id = mysqli_insert_id($conn);

header("Location: invoice.php?id=".$order_id);

?>