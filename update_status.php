<?php
include 'db.php';

if(isset($_GET['id']) && isset($_GET['status'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['status'];

    // Database mein status update karne ki query
    $sql = "UPDATE orders SET status = '$new_status' WHERE id = '$order_id'";

    if(mysqli_query($conn, $sql)) {
        header("Location: admin_orders.php"); // Wapis admin page par le jayega
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>