<?php
include 'db_connect.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

$sql = "SELECT t.transaction_id, t.transaction_date, b.name as buyer_name, p.product_name, t.quantity, t.total_amount
        FROM transactions t
        JOIN buyers b ON t.buyer_id = b.id
        JOIN products p ON t.product_id = p.id
        WHERE (b.name LIKE :search OR p.product_name LIKE :search)";
if ($from_date && $to_date) {
    $sql .= " AND t.transaction_date BETWEEN TO_DATE(:from_date,'YYYY-MM-DD') AND TO_DATE(:to_date,'YYYY-MM-DD')";
}
$sql .= " ORDER BY t.transaction_date DESC";

$stid = oci_parse($conn, $sql);
$search_param = "%$search%";
oci_bind_by_name($stid, ":search", $search_param);
if ($from_date && $to_date) {
    oci_bind_by_name($stid, ":from_date", $from_date);
    oci_bind_by_name($stid, ":to_date", $to_date);
}
oci_execute($stid);
?>

<h2>Transactions List</h2>
<form method="get">
    <input type="text" name="search" placeholder="Search by buyer/product..." value="<?php echo htmlspecialchars($search); ?>">
    From: <input type="date" name="from_date" value="<?php echo $from_date; ?>">
    To: <input type="date" name="to_date" value="<?php echo $to_date; ?>">
    <input type="submit" value="Search">
</form>

<table border="1" cellpadding="5">
<tr>
    <th>Transaction ID</th>
    <th>Date</th>
    <th>Buyer</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total Amount</th>
</tr>
<?php while ($row = oci_fetch_assoc($stid)) { ?>
<tr>
    <td><a href="transaction_detail.php?id=<?php echo $row['TRANSACTION_ID']; ?>"><?php echo $row['TRANSACTION_ID']; ?></a></td>
    <td><?php echo $row['TRANSACTION_DATE']; ?></td>
    <td><?php echo $row['BUYER_NAME']; ?></td>
    <td><?php echo $row['PRODUCT_NAME']; ?></td>
    <td><?php echo $row['QUANTITY']; ?></td>
    <td><?php echo $row['TOTAL_AMOUNT']; ?></td>
</tr>
<?php } ?>
</table>
