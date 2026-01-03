<?php
session_start();
include('db_config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data lena
    $user_id = mysqli_real_escape_string($conn, $_POST['user_name']); 
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Database mein check karna (Column names: email aur password)
    $sql = "SELECT * FROM users WHERE email = '$user_id' AND password = '$password'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        // Session mein operator ka naam save karna
        $_SESSION['user_name'] = $row['name']; 
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('ACCESS DENIED: Ghalat ID ya Password!'); window.location='login.php';</script>";
    }
}
?>