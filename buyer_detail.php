<?php
include 'db_connect.php';
$buyer_id = $_GET['id'];

// Buyer info
$buyer_sql = "SELECT * FROM buyers WHERE id = :id";
$stid = oci_parse($conn, $buyer_sql);
oci_bind_by_name($stid, ":id", $buyer_id);
oci_execute($stid);
$buyer = oci_fetch_assoc($stid);

// Purchase history
$history_sql = "SELECT t.transaction_id, t.transaction_date, p.product_name, t.quantity, t.total_amount
                FROM transactions t
                JOIN products p ON t.product_id = p.id
                WHERE t.buyer_id = :id
                ORDER BY t.transaction_date DESC";
$stid2 = oci_parse($conn, $history_sql);
oci_bind_by_name($stid2, ":id", $buyer_id);
oci_execute($stid2);
?>

<h2>Buyer Details: <?php echo $buyer['NAME']; ?></h2>
<p>Email: <?php echo $buyer['EMAIL']; ?></p>
<p>Phone: <?php echo $buyer['PHONE']; ?></p>
<p>Address: <?php echo $buyer['ADDRESS']; ?></p>

<h3>Purchase History</h3>
<table border="1" cellpadding="5">
<tr>
    <th>Transaction ID</th>
    <th>Date</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total Amount</th>
</tr>
<?php while($row = oci_fetch_assoc($stid2)) { ?>
<tr>
    <td><?php echo $row['TRANSACTION_ID']; ?></td>
    <td><?php echo $row['TRANSACTION_DATE']; ?></td>
    <td><?php echo $row['PRODUCT_NAME']; ?></td>
    <td><?php echo $row['QUANTITY']; ?></td>
    <td><?php echo $row['TOTAL_AMOUNT']; ?></td>
</tr>
<?php } ?>
</table>
