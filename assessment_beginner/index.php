<?php
session_start();

// If NOT logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// Dashboard stats
$total_clients  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM clients"))['cnt'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM bookings"))['cnt'];
$total_payments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS total FROM payments"))['total'];
$pending_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM bookings WHERE status='PENDING'"))['cnt'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="/assessment_beginner/assets/style.css">
</head>
<body>

<?php include "nav.php"; ?>

<div class="container">
  <h2>Dashboard</h2>
  <p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong>!</p>

  <div class="stats">
    <div class="stat-box">
      <h3><?php echo $total_clients; ?></h3>
      <p>Total Clients</p>
    </div>
    <div class="stat-box">
      <h3><?php echo $total_bookings; ?></h3>
      <p>Total Bookings</p>
    </div>
    <div class="stat-box">
      <h3><?php echo $pending_count; ?></h3>
      <p>Pending Bookings</p>
    </div>
    <div class="stat-box">
      <h3>₱<?php echo number_format($total_payments, 2); ?></h3>
      <p>Total Revenue</p>
    </div>
  </div>
</div>

</body>
</html>