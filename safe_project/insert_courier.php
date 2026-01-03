<?php
session_start();
include('db_config.php');

if(isset($_POST['save_courier'])) {
    $c_no = mysqli_real_escape_string($conn, $_POST['consignment_no']);
    $s_name = mysqli_real_escape_string($conn, $_POST['sender_name']);
    $s_city = mysqli_real_escape_string($conn, $_POST['sender_city']);
    $r_name = mysqli_real_escape_string($conn, $_POST['receiver_name']);
    $r_city = mysqli_real_escape_string($conn, $_POST['receiver_city']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $status = "Pending";

    $query = "INSERT INTO couriers (consignment_no, sender_name, sender_city, receiver_name, receiver_city, weight, price, status) 
              VALUES ('$c_no', '$s_name', '$s_city', '$r_name', '$r_city', '$weight', '$price', '$status')";

    if(mysqli_query($conn, $query)) {
        echo "<script>alert('SATELLITE DISPATCH SUCCESSFUL'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>