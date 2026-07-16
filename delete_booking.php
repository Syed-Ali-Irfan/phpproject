<?php
$con = mysqli_connect("localhost", "root", "", "movie_website");

$id = $_GET['id'];
mysqli_query($con, "DELETE FROM bookings WHERE id = $id");
header("Location: admin.php");
