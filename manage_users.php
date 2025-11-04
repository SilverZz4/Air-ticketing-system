<?php
session_start();
include('../config/db_connect.php');
include('../includes/functions.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../index.php");
    exit();
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM customers WHERE customer_id = $id");
    header("Location: manage_users.php");
    exit();
}

$users = $conn->query("SELECT * FROM customers ORDER BY customer_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #001a33, #004080); color: #fff; font-family: 'Poppins', sans-serif; }
        .container { max-width: 950px; margin-top: 80px; background: rgba(255,255,255,0.1); padding: 40px; border-radius: 15px; }
        .table thead { background: rgba(255,255,255,0.2); color: #ffcc00; }
        .table tbody tr:hover { background: rgba(255,255,255,0.15); }
        .btn-delete { background-color: #dc3545; color: white; border: none; }
        .btn-delete:hover { background-color: #b52a36; }
        .btn-back { background-color: #ffcc00; color: #000; border: none; }
        .btn-back:hover { background-color: #e6b800; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">👥 Manage Users</h2>

    <?php if ($users->num_rows > 0): ?>
        <table class="table table-bordered table-light text-dark text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Age Group</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['customer_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['age']); ?></td>
                        <td>
                            <a href="manage_users.php?delete=<?php echo $row['customer_id']; ?>" 
                               class="btn btn-delete btn-sm"
                               onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No registered users found.</p>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-back">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
