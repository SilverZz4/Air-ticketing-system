<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');


if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a2d9b1c8b5.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(to right, #001a33, #004080);
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        .dashboard-container {
            max-width: 900px;
            margin: 80px auto;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            padding: 40px;
        }
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .dashboard-header h2 {
            font-weight: 700;
            color: #ffcc00;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card-btn {
            width: 250px;
            padding: 20px;
            background: rgba(255,255,255,0.15);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.3);
            text-align: center;
            transition: 0.3s ease;
        }
        .card-btn:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-5px);
        }
        .card-btn i {
            font-size: 40px;
            color: #ffcc00;
            margin-bottom: 10px;
        }
        .card-btn a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        .logout-btn {
            text-align: center;
            margin-top: 40px;
        }
        .logout-btn a {
            background-color: #dc3545;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            transition: 0.3s ease;
        }
        .logout-btn a:hover {
            background-color: #b52a36;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h2>Welcome, Admin 👨‍✈️</h2>
        <p>Manage flights, users, and bookings from one control panel.</p>
    </div>

    <div class="nav-buttons">
        <div class="card-btn">
            <i class="fas fa-plus-circle"></i>
            <h5><a href="add_flight.php">Add Destination</a></h5>
        </div>

        <div class="card-btn">
            <i class="fas fa-plane"></i>
            <h5><a href="view_bookings.php">View Bookings</a></h5>
        </div>

        <div class="card-btn">
            <i class="fas fa-users"></i>
            <h5><a href="manage_users.php">Manage Users</a></h5>
        </div>
    </div>

    <div class="logout-btn">
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>
