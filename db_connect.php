<?php
// Oracle DB connection using OCI
$username = "your_username";
$password = "your_password";
$connection_string = "localhost/XEPDB1"; // Replace with your Oracle service name

$conn = oci_connect($username, $password, $connection_string);

if (!$conn) {
    $e = oci_error();
    echo "Connection failed: " . $e['message'];
    exit;
}
?>
