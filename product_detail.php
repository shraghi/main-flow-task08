<?php
include 'db_connect.php';
$product_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id = :id";
$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ":id", $product_id);
oci_execute($stid);
$product = oci_fetch_assoc($stid);
?>

<h2>Product Details: <?php echo $product['PRODUCT_NAME']; ?></h2>
<p>Category: <?php echo $product['CATEGORY']; ?></p>
<p>Price: <?php echo $product['PRICE']; ?></p>
<p>Stock: <?php echo $product['STOCK']; ?></p>
<p>Description: <?php echo $product['DESCRIPTION']; ?></p>
<p>Supplier: <?php echo $product['SUPPLIER']; ?></p>
