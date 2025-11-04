<?php
session_start();
require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/includes/functions.php';


$admin_password = "admin123";


if (isset($_POST['admin_login'])) {
    $input_pass = sanitizeInput($_POST['admin_password']);
    if ($input_pass === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid Admin Password!";
    }
}


if (isset($_POST['user_login'])) {
    $name = sanitizeInput($_POST['name']);
    $password = sanitizeInput($_POST['password']);

    if ($conn) {
        $query = "SELECT * FROM customers WHERE name = ? AND password = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $name, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['customer_id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: user/index.php");
            exit();
        } else {
            $error = "Invalid Username or Password!";
        }
    } else {
        $error = "Database connection failed!";
    }
}


if (isset($_POST['register'])) {
    $name = sanitizeInput($_POST['r_name']);
    $password = sanitizeInput($_POST['r_password']);
    $gender = sanitizeInput($_POST['r_gender']);
    $age = "Adult";

    if ($conn) {
        
        $check = $conn->prepare("SELECT * FROM customers WHERE name=?");
        $check->bind_param("s", $name);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "User already exists!";
        } else {
            
            $insert = $conn->prepare("INSERT INTO customers (name, password, gender, age) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $name, $password, $gender, $age);

            if ($insert->execute()) {
                $success = "Registration successful! Please log in.";
            } else {
                $error = "Error during registration.";
            }
        }
    } else {
        $error = "Database connection failed!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #004080, #0073e6);
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            max-width: 800px;
            margin-top: 80px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .btn-custom {
            background-color: #004080;
            color: white;
        }
        .btn-custom:hover {
            background-color: #0066cc;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">✈️ Welcome to Air Ticketing System</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php elseif (isset($success)): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="card p-4 bg-light text-dark">
        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button">User Login</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button">Register</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button">Admin Login</button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            
            <div class="tab-pane fade show active" id="login" role="tabpanel">
                <form method="POST">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="user_login" class="btn btn-custom w-100">Login</button>
                </form>
            </div>

            
            <div class="tab-pane fade" id="register" role="tabpanel">
                <form method="POST">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="r_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="r_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Gender</label>
                        <select name="r_gender" class="form-select">
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <button type="submit" name="register" class="btn btn-success w-100">Register</button>
                </form>
            </div>

            
            <div class="tab-pane fade" id="admin" role="tabpanel">
                <form method="POST">
                    <div class="mb-3">
                        <label>Admin Password</label>
                        <input type="password" name="admin_password" class="form-control" required>
                    </div>
                    <button type="submit" name="admin_login" class="btn btn-danger w-100">Login as Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
