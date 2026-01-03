<?php
include('db_config.php');
if(isset($_POST['update'])) {
    $id = $_POST['c_id'];
    $status = $_POST['new_status'];
    
    // Status update karne ki query
    $sql = "UPDATE couriers SET status='$status' WHERE id=$id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: view_couriers.php");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>