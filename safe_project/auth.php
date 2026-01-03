<?php
session_start();
include('db_config.php');
if(isset($_POST['login'])) {
    $e = $_POST['email']; $p = $_POST['password'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$e' AND password='$p'");
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $_SESSION['user_name'] = $row['name'];
        header("Location: admin_dashboard.php");
    } else {
        echo "<script>alert('Ghalat Password'); window.location='login.php';</script>";
    }
}
?>