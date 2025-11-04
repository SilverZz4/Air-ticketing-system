<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$flights = [];

if (isset($_POST['search'])) {
    $from = sanitizeInput($_POST['from']);
    $to = sanitizeInput($_POST['to']);

    
    $sql = "SELECT * FROM destinations WHERE 1=1";
    $params = [];
    $types = "";

    if (!empty($from)) {
        $sql .= " AND from_city LIKE ?";
        $params[] = "%{$from}%";
        $types .= "s";
    }

    if (!empty($to)) {
        $sql .= " AND to_city LIKE ?";
        $params[] = "%{$to}%";
        $types .= "s";
    }

    $query = $conn->prepare($sql);
    if (!empty($params)) {
        $query->bind_param($types, ...$params);
    }
    $query->execute();
    $flights = $query->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Flights - Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #002244, #0055aa); color: #fff; font-family: 'Poppins', sans-serif; }
        .container { max-width: 950px; margin-top: 80px; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 15px; }
        .btn-custom { background-color: #ffcc00; color: #000; border: none; }
        .btn-custom:hover { background-color: #e6b800; }
        table th, table td { vertical-align: middle; }
        .table thead { background: rgba(255,255,255,0.2); color: #ffcc00; }
        .table tbody tr:hover { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">✈️ Search Available Flights</h2>

    <form method="POST">
        <div class="row mb-4">
            <div class="col-md-5">
                <label>From:</label>
                <input type="text" name="from" class="form-control" placeholder="e.g., Mumbai">
            </div>
            <div class="col-md-5">
                <label>To:</label>
                <input type="text" name="to" class="form-control" placeholder="e.g., Delhi">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" name="search" class="btn btn-custom w-100">Search</button>
            </div>
        </div>
    </form>

    <?php if (!empty($flights) && $flights->num_rows > 0): ?>
        <table class="table table-bordered table-light text-dark mt-4 text-center">
            <thead>
                <tr>
                    <th>From</th>
                    <th>To</th>
                    <th>Price (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $flights->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['from_city']); ?></td>
                        <td><?php echo htmlspecialchars($row['to_city']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($row['price'], 2)); ?></td>
                        <td>
                            <a href="book_ticket.php?dest_id=<?php echo $row['destination_id']; ?>" class="btn btn-success btn-sm">Book</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif (isset($_POST['search'])): ?>
        <p class="text-center mt-3 text-light">⚠️ No flights found for your search criteria.</p>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-warning">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
