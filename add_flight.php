<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../index.php");
    exit();
}


if (isset($_POST['add_flight'])) {
    $from = sanitizeInput($_POST['from_city']);
    $to = sanitizeInput($_POST['to_city']);
    $price = floatval($_POST['price']);

    $stmt = $conn->prepare("INSERT INTO destinations (from_city, to_city, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $from, $to, $price);
    if ($stmt->execute()) {
        $success = "Destination added successfully!";
    } else {
        $error = "Error adding destination.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Destination - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #001a33, #004080); color: #fff; font-family: 'Poppins', sans-serif; }
        .container { max-width: 700px; margin-top: 100px; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 15px; }
        .btn-custom { background-color: #ffcc00; color: #000; border: none; }
        .btn-custom:hover { background-color: #e6b800; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">✈️ Add New Destination</h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>From City</label>
            <input type="text" name="from_city" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>To City</label>
            <input type="text" name="to_city" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Price (₹)</label>
            <input type="number" name="price" class="form-control" step="0.01" required>
        </div>
        <button type="submit" name="add_flight" class="btn btn-custom w-100">Add Destination</button>
    </form>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
