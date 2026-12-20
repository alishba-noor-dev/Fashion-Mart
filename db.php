<?php
// Pehle check karte hain ke session shuru hai ya nahi, taake error na aaye
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "fashion_mart_db");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// Security Check: Agar user login nahi hai aur kisi aur page par jane ki koshish kare
// To ye use pakar kar wapas login.php par bhej dega.
if (!isset($_SESSION['admin_user']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}
?>