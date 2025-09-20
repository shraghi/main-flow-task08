<?php
include 'db_connect.php';

// Search query
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Fetch buyers
$sql = "SELECT * FROM buyers 
        WHERE name LIKE :search OR email LIKE :search OR phone LIKE :search
        ORDER BY name ASC";

$stid = oci_parse($conn, $sql);
$search_param = "%$search%";
oci_bind_by_name($stid, ":search", $search_param);
oci_execute($stid);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buyers List</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { cursor: pointer; }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>
<h2>Buyers List</h2>

<form method="get">
    <input type="text" name="search" placeholder="Search buyers..." value="<?php echo htmlspecialchars($search); ?>">
    <input type="submit" value="Search">
</form>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
    </tr>
    <?php while ($row = oci_fetch_assoc($stid)) { ?>
        <tr>
            <td><a href="buyer_detail.php?id=<?php echo $row['ID']; ?>"><?php echo $row['NAME']; ?></a></td>
            <td><?php echo $row['EMAIL']; ?></td>
            <td><?php echo $row['PHONE']; ?></td>
            <td><?php echo $row['ADDRESS']; ?></td>
        </tr>
    <?php } ?>
</table>
</body>
</html>
