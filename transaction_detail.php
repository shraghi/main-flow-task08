<?php
include 'db_connect.php';
$tid = $_GET['id'];

$sql = "SELECT t.*, b.name as buyer_name, p.product_name
        FROM transactions t
        JOIN buyers b ON t.buyer_id = b.id
        JOIN products p ON t.product_id = p.id
        WHERE t.transaction_id = :id";
$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ":id", $tid);
oci_execute($stid);
$transaction = oci_fetch_assoc($stid);
?>

<h2>Transaction Details</h2>
<p>Transaction ID: <?php echo $transaction['TRANSACTION_ID']; ?></p>
<p>Date: <?php echo $transaction['TRANSACTION_DATE']; ?></p>
<p>Buyer: <?php echo $transaction['BUYER_NAME']; ?></p>
<p>Product: <?php echo $transaction['PRODUCT_NAME']; ?></p>
<p>Quantity: <?php echo $transaction['QUANTITY']; ?></p>
<p>Total Amount: <?php echo $transaction['TOTAL_AMOUNT']; ?></p>
<p>Payment Method: <?php echo $transaction['PAYMENT_METHOD']; ?></p>
<p>Order Status: <?php echo $transaction['ORDER_STATUS']; ?></p>
<p>Notes: <?php echo $transaction['NOTES']; ?></p>
