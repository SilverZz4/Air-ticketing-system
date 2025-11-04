<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../index.php");
    exit();
}

$query = $conn->query("
    SELECT 
        t.ticket_id,
        c.name AS customer_name,
        d.from_city,
        d.to_city,
        d.price,
        t.booking_date
    FROM tickets t
    JOIN customers c ON t.customer_id = c.customer_id
    JOIN destinations d ON t.destination_id = d.destination_id
    ORDER BY t.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Bookings - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #001a33, #004080); color: #fff; font-family: 'Poppins', sans-serif; }
        .container { max-width: 1100px; margin-top: 80px; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 15px; }
        .table thead { background: rgba(255,255,255,0.2); color: #ffcc00; }
        .table tbody tr:hover { background: rgba(255,255,255,0.15); }
        .btn-back { background-color: #ffcc00; color: #000; border: none; }
        .btn-back:hover { background-color: #e6b800; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">📘 All Flight Bookings</h2>

    <?php if ($query->num_rows > 0): ?>
        <table class="table table-bordered table-light text-dark text-center">
            <thead>
                <tr>
                    <th>Ticket ID</th>
                    <th>Customer</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Price (₹)</th>
                    <th>Booking Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['ticket_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['from_city']); ?></td>
                        <td><?php echo htmlspecialchars($row['to_city']); ?></td>
                        <td><?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['booking_date']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No bookings found.</p>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-back">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
