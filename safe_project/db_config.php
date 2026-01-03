<?php
$conn = mysqli_connect("localhost", "root", "", "coding");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>