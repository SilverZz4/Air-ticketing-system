<?php

session_start();
?>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Air Ticketing System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['admin_logged_in'])): ?>
            <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="../admin/add_flight.php">Add Destination</a></li>
            <li class="nav-item"><a class="nav-link" href="../admin/view_bookings.php">Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="../admin/manage_users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="../admin/logout.php">Logout</a></li>
        <?php elseif (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="../user/index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="../user/search_flights.php">Search</a></li>
            <li class="nav-item"><a class="nav-link" href="../user/my_bookings.php">My Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="../user/logout.php">Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#login">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
