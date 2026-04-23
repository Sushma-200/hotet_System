<?php include 'navbar.php'; ?>

<?php include 'db.php'; ?>

<h2>Manage Guests</h2>

<!-- ADD GUEST FORM -->

<form method="POST">
    <input type="text" name="name" placeholder="Guest Name" required>
    <input type="text" name="phone" placeholder="Phone">
    <input type="email" name="email" placeholder="Email">

```
<button type="submit" name="add_guest">Add Guest</button>
```

</form>

<?php
// INSERT GUEST
if(isset($_POST['add_guest'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "INSERT INTO guests (name, phone, email) 
            VALUES ('$name', '$phone', '$email')";

    if($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>Guest Added Successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>

<h3>All Guests</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM guests");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['guest_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['email']}</td>
    </tr>";
}
?>

</table>

</div>
</body>
</html>
