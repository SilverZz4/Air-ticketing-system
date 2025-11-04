<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['ticket_id'])) {
    echo "<h3 style='color:white; text-align:center;'>Invalid ticket request.</h3>";
    exit();
}

$ticket_id = intval($_GET['ticket_id']);
$user_id = $_SESSION['user_id'];


$query = $conn->prepare("
    SELECT 
        t.ticket_id,
        t.booking_date,
        d.from_city,
        d.to_city,
        d.price,
        c.name,
        c.gender,
        c.age
    FROM tickets t
    JOIN destinations d ON t.destination_id = d.destination_id
    JOIN customers c ON t.customer_id = c.customer_id
    WHERE t.ticket_id = ? AND t.customer_id = ?
");
$query->bind_param("ii", $ticket_id, $user_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "<h3 style='color:white; text-align:center;'>No such ticket found or unauthorized access.</h3>";
    exit();
}

$ticket = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Ticket - Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #001a33, #004080);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }
        .ticket-container {
            max-width: 800px;
            margin: 80px auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            padding: 40px;
        }
        .ticket-header {
            text-align: center;
            border-bottom: 3px solid #004080;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .ticket-header h2 {
            color: #004080;
            font-weight: 700;
        }
        .ticket-info h4 {
            color: #004080;
            margin-bottom: 20px;
        }
        .ticket-details {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .ticket-section {
            width: 48%;
            margin-bottom: 20px;
        }
        .ticket-section p {
            margin: 5px 0;
            font-size: 16px;
        }
        .print-btn {
            background-color: #ffcc00;
            color: #000;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        .print-btn:hover {
            background-color: #e6b800;
        }
        .text-center a {
            text-decoration: none;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: #fff;
            }
        }
    </style>
</head>
<body>

<div class="ticket-container">
    <div class="ticket-header">
        <h2>✈️ Air Ticket Confirmation</h2>
        <p>Booking Reference: <strong>#<?php echo $ticket['ticket_id']; ?></strong></p>
    </div>

    <div class="ticket-info">
        <h4>Passenger Details</h4>
        <div class="ticket-details">
            <div class="ticket-section">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($ticket['name']); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($ticket['gender']); ?></p>
                <p><strong>Age Group:</strong> <?php echo htmlspecialchars($ticket['age']); ?></p>
            </div>
            <div class="ticket-section">
                <p><strong>Booking Date:</strong> <?php echo htmlspecialchars($ticket['booking_date']); ?></p>
                <p><strong>Ticket ID:</strong> <?php echo htmlspecialchars($ticket['ticket_id']); ?></p>
            </div>
        </div>

        <h4 class="mt-4">Flight Details</h4>
        <div class="ticket-details">
            <div class="ticket-section">
                <p><strong>From:</strong> <?php echo htmlspecialchars($ticket['from_city']); ?></p>
                <p><strong>To:</strong> <?php echo htmlspecialchars($ticket['to_city']); ?></p>
            </div>
            <div class="ticket-section">
                <p><strong>Price:</strong> ₹<?php echo htmlspecialchars(number_format($ticket['price'], 2)); ?></p>
                <p><strong>Status:</strong> <span class="text-success fw-bold">Confirmed</span></p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="print-btn me-3">🖨️ Print Ticket</button>
        <a href="my_bookings.php" class="btn btn-secondary">⬅ Back to My Bookings</a>
    </div>
</div>

</body>
</html>
