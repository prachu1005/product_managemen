<?php
include 'connection.php';

// Check if deleteid is passed
if (!isset($_GET['deleteid'])) {
    die("No product ID specified.");
}

$id = (int)$_GET['deleteid'];

// Delete product
$sql = "DELETE FROM product_management WHERE id=$id";
$result = mysqli_query($conn, $sql);

if ($result) {
    // Redirect to index.php after deletion
    header("Location: index.php");
    exit;
} else {
    die("Error deleting product: " . mysqli_error($conn));
}
?>
