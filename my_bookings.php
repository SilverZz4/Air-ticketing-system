<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$query = $conn->prepare("
    SELECT 
        t.ticket_id, 
        d.from_city, 
        d.to_city, 
        d.price, 
        t.booking_date 
    FROM tickets t 
    JOIN destinations d ON t.destination_id = d.destination_id 
    WHERE t.customer_id = ?
    ORDER BY t.booking_date DESC
");
$query->bind_param("i", $user_id);
$query->execute();
$bookings = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #002244, #0055aa); color: #fff; font-family: 'Poppins', sans-serif; }
        .container { max-width: 900px; margin-top: 80px; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 15px; }
        .btn-ticket { background-color: #ffcc00; color: #000; border: none; }
        .btn-ticket:hover { background-color: #e6b800; }
        .table thead { background: rgba(255,255,255,0.2); color: #ffcc00; }
        .table tbody tr:hover { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">🎫 My Bookings</h2>

    <?php if ($bookings->num_rows > 0): ?>
        <table class="table table-bordered table-light text-dark text-center">
            <thead>
                <tr>
                    <th>From</th>
                    <th>To</th>
                    <th>Price (₹)</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['from_city']); ?></td>
                        <td><?php echo htmlspecialchars($row['to_city']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($row['price'], 2)); ?></td>
                        <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
                        <td>
                            <a href="view_ticket.php?ticket_id=<?php echo $row['ticket_id']; ?>" class="btn btn-ticket btn-sm">View Ticket</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">You haven’t booked any flights yet.</p>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-warning">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
