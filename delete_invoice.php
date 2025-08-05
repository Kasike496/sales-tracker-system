<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM invoices WHERE id = $id");

header("Location: fetch_sales.php?msg=Invoice+Deleted");
exit;
?>
