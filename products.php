<?php
include 'db_connect.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM products 
        WHERE product_name LIKE :search OR category LIKE :search
        ORDER BY product_name ASC";

$stid = oci_parse($conn, $sql);
$search_param = "%$search%";
oci_bind_by_name($stid, ":search", $search_param);
oci_execute($stid);
?>

<h2>Products List</h2>
<form method="get">
    <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
    <input type="submit" value="Search">
</form>

<table border="1" cellpadding="5">
<tr>
    <th>Product Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Description</th>
</tr>
<?php while ($row = oci_fetch_assoc($stid)) { ?>
<tr style="background-color: <?php 
    echo ($row['STOCK'] > 10 ? 'lightgreen' : ($row['STOCK'] > 0 ? 'yellow' : 'red')); 
?>">
    <td><a href="product_detail.php?id=<?php echo $row['ID']; ?>"><?php echo $row['PRODUCT_NAME']; ?></a></td>
    <td><?php echo $row['CATEGORY']; ?></td>
    <td><?php echo $row['PRICE']; ?></td>
    <td><?php echo $row['STOCK']; ?></td>
    <td><?php echo $row['DESCRIPTION']; ?></td>
</tr>
<?php } ?>
</table>
