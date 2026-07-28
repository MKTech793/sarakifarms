<?php

include 'includes/db.php';

$status = "";

if(isset($_POST['track']))
{
    $tracking = $_POST['tracking'];

    $result = mysqli_query(
    $conn,
    "SELECT * FROM orders
    WHERE tracking_code='$tracking'"
    );

    if(mysqli_num_rows($result)>0)
    {
        $order = mysqli_fetch_assoc($result);

        $status = $order['status'];
    }
    else
    {
        $status = "Tracking code not found";
    }
}

?>

<form method="POST">

<input
type="text"
name="tracking"
placeholder="Enter Tracking Code">

<button
type="submit"
name="track">
Track Order
</button>

</form>

<h2>
<?= $status; ?>
</h2>