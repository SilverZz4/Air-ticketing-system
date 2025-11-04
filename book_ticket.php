<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['dest_id'])) {
    $destination_id = intval($_GET['dest_id']);
    $user_id = $_SESSION['user_id'];
    $booking_date = date('Y-m-d');

    $insert = $conn->prepare("INSERT INTO tickets (customer_id, destination_id, booking_date) VALUES (?, ?, ?)");
    $insert->bind_param("iis", $user_id, $destination_id, $booking_date);

    if ($insert->execute()) {
        $success = "Your flight has been booked successfully!";
    } else {
        $error = "Failed to book the flight. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Status - Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #002244, #0055aa); color: #fff; font-family: 'Poppins', sans-serif; }
        .container { max-width: 600px; margin-top: 150px; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 15px; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <?php if (isset($success)): ?>
        <h3 class="text-success"><?php echo $success; ?></h3>
    <?php elseif (isset($error)): ?>
        <h3 class="text-danger"><?php echo $error; ?></h3>
    <?php endif; ?>

    <div class="mt-4">
        <a href="my_bookings.php" class="btn btn-warning">View My Bookings</a>
    </div>
</div>
</body>
</html>
