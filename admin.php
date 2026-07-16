<?php
$con = mysqli_connect("localhost", "root", "", "movie_website");
$result = mysqli_query($con, "SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id");
?>

<h2>🎬 Admin - Bookings</h2>
<table>
<tr>
  <th>ID</th>
  <th>User</th>
  <th>Movie</th>
  <th>Date</th>
  <th>Time</th>
  <th>Type</th>
  <th>Qty</th>
  <th>Seats</th>
  <th>Total</th>
  <th>Action</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['username'] ?></td>
  <td><?= $row['movie_name'] ?></td>
  <td><?= $row['show_date'] ?></td>
  <td><?= $row['show_time'] ?></td>
  <td><?= ucfirst($row['ticket_type']) ?></td>
  <td><?= $row['ticket_qty'] ?></td>
  <td><?= $row['seats'] ?></td>
  <td>$<?= number_format($row['total_price'], 2) ?></td>
  <td>
    <a href="update_booking.php?id=<?= $row['id'] ?>">Update</a> | 
    <a href="delete_booking.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this booking?');">Delete</a>
  </td>
</tr>
<?php } ?>
</table>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: url('https://images.unsplash.com/photo-1509223197845-458d87318791?auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
  margin: 0;
  padding: 40px;
  color: #fff;
}
h2 {
  text-align: center;
  margin-bottom: 30px;
  color: #fff;
}
table {
  width: 95%;
  margin: auto;
  border-collapse: collapse;
  background-color: rgba(255,255,255,0.95);
  color: #333;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
  border-radius: 8px;
  overflow: hidden;
}
th, td {
  padding: 14px 18px;
  text-align: center;
  border-bottom: 1px solid #e1e1e1;
}
th {
  background-color: #007bff;
  color: white;
}
tr:nth-child(even) {
  background-color: #f9f9f9;
}
tr:hover {
  background-color: #e9f2ff;
}
a {
  color: #dc3545;
  text-decoration: none;
  font-weight: bold;
}
a:hover {
  color: #a71d2a;
}
</style>
