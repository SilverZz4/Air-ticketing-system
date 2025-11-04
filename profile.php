<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #002244, #0055aa);
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        .profile-container {
            max-width: 700px;
            margin: 100px auto;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-header h2 {
            color: #000000ff;
            font-weight: 700;
        }
        .profile-table th {
            color: #000000ff;
        }
        .btn-back {
            background-color: #ffcc00;
            color: #000;
            border: none;
        }
        .btn-back:hover {
            background-color: #e6b800;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <div class="profile-header">
        <h2><?php echo htmlspecialchars($user['name']); ?>'s Profile</h2>
        <p>Your registered account details</p>
    </div>

    <table class="table table-bordered table-light text-dark profile-table">
        <tr>
            <th>Customer ID</th>
            <td><?php echo htmlspecialchars($user['customer_id']); ?></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?php echo htmlspecialchars($user['gender']); ?></td>
        </tr>
        <tr>
            <th>Age Group</th>
            <td><?php echo htmlspecialchars($user['age']); ?></td>
        </tr>
    </table>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-back">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
