<?php
include "../db.php";
 
$sql = "
SELECT b.*, c.full_name AS client_name, s.service_name
FROM bookings b
JOIN clients c ON b.client_id = c.client_id
JOIN services s ON b.service_id = s.service_id
ORDER BY b.booking_id ASC
";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bookings</title>
</head>
<body>
<?php include "../nav.php"; ?>
 
<div class="container">
  <h2>Bookings</h2>
  
  <a class="btn" href="bookings_create.php">Add Booking</a>
  <br><br>
   
  <table>
    <tr>
      <th>ID</th>
      <th>Client</th>
      <th>Service</th>
      <th>Date</th>
      <th>Hours</th>
      <th>Total</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php while($b = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo $b['booking_id']; ?></td>
        <td><?php echo $b['client_name']; ?></td>
        <td><?php echo $b['service_name']; ?></td>
        <td><?php echo $b['booking_date']; ?></td>
        <td><?php echo $b['hours']; ?></td>
        <td>₱<?php echo number_format($b['total_cost'],2); ?></td>
        <td><?php echo $b['status']; ?></td>
        <td>
          <a class="btn" href="payment_process.php?booking_id=<?php echo $b['booking_id']; ?>">Process Payment</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</div>

</body>
</html>