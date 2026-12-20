<?php
include 'db.php'; // Aapki database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data receive karna
    $customer_name = mysqli_real_escape_string($conn, $_POST['name']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $customer_address = mysqli_real_escape_string($conn, $_POST['address']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $total_price = mysqli_real_escape_string($conn, $_POST['total_price']);

    // Database mein Order save karne ki query
    // Note: Pehle check karein ke aapne 'orders' table banaya hai ya nahi
    $sql = "INSERT INTO orders (customer_name, customer_phone, customer_address, product_name, price) 
            VALUES ('$customer_name', '$customer_phone', '$customer_address', '$product_name', '$total_price')";

    if (mysqli_query($conn, $sql)) {
        // Agar order save ho jaye to Success Message dikhayein
        echo "<script>
                alert('Mubarak ho! Aapka Order mil gaya hai. Hum jald apse rabta karenge.');
                window.location.href='shop.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>