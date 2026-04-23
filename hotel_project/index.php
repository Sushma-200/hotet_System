<?php include 'navbar.php'; ?>

<?php include 'db.php'; ?>

<h2>Dashboard</h2>

<?php
$rooms = $conn->query("SELECT COUNT(*) as total FROM rooms")->fetch_assoc()['total'];
$guests = $conn->query("SELECT COUNT(*) as total FROM guests")->fetch_assoc()['total'];
$bookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
?>

<p>Total Rooms: <?php echo $rooms; ?></p>
<p>Total Guests: <?php echo $guests; ?></p>
<p>Total Bookings: <?php echo $bookings; ?></p>

</div>
</body>
</html>
