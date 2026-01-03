<?php
include('db_config.php');
$status_msg = "No Record Found!";
$found = false;

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM couriers WHERE consignment_no='$id'");
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $found = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tracking Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen p-6">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-lg">
        <?php if($found) { ?>
            <h2 class="text-2xl font-bold text-blue-900 mb-4 border-b pb-2">Shipment Found!</h2>
            <div class="space-y-4 text-lg">
                <p><strong>Tracking ID:</strong> <span class="text-orange-600 font-mono"><?php echo $row['consignment_no']; ?></span></p>
                <p><strong>Sender:</strong> <?php echo $row['sender_name']; ?></p>
                <p><strong>Receiver:</strong> <?php echo $row['receiver_name']; ?></p>
                <p><strong>Current Status:</strong> 
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-bold uppercase text-sm">
                        <?php echo $row['status']; ?>
                    </span>
                </p>
            </div>
        <?php } else { ?>
            <h2 class="text-2xl font-bold text-red-600">Error: <?php echo $status_msg; ?></h2>
        <?php } ?>
        <br>
        <a href="index.php" class="bg-gray-800 text-white px-4 py-2 rounded">Try Again</a>
    </div>
</body>
</html>