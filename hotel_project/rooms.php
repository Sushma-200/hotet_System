<?php include 'navbar.php'; ?>

<?php include 'db.php'; ?>

<h2>Manage Rooms</h2>
<form method="POST">
    <input type="text" name="room_number" placeholder="Room Number" required>

```
<select name="room_type">
    <option>Single</option>
    <option>Double</option>
    <option>Deluxe</option>
</select>

<input type="number" name="price" placeholder="Price" required>

<button type="submit" name="add_room">Add Room</button>
```

</form>
<form method="POST">
    <input type="text" name="room_number" placeholder="Room Number" required>

```
<select name="room_type">
    <option>Single</option>
    <option>Double</option>
    <option>Deluxe</option>
</select>

<input type="number" name="price" placeholder="Price" required>

<button type="submit" name="add_room">Add Room</button>
```

</form>
<?php
if(isset($_POST['add_room'])) {
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO rooms (room_number, room_type, price) 
                  VALUES ('$room_number', '$room_type', '$price')");
}
?>
<h3>All Rooms</h3>

<table>
<tr>
    <th>ID</th>
    <th>Room Number</th>
    <th>Type</th>
    <th>Price</th>
    <th>Status</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM rooms");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['room_id']}</td>
        <td>{$row['room_number']}</td>
        <td>{$row['room_type']}</td>
        <td>{$row['price']}</td>
        <td>{$row['status']}</td>
    </tr>";
}
?>

</table>

</div>
</body>
</html>
