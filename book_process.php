<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "movie_website");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];
$movie = $_POST['movie'];
$date = $_POST['date'];
$time = $_POST['time'];
$type = $_POST['ticket_type'];
$qty = $_POST['ticket_qty'];

// Seat handling
if (!empty($_POST['seat'])) {
    $seats = implode(",", $_POST['seat']); // user selected seats
} else {
    // Random seat assign if user did not pick
    $rows = range('A', 'E');
    $cols = range(1, 8);
    $allSeats = [];
    foreach ($rows as $r) {
        foreach ($cols as $c) {
            $allSeats[] = $r.$c;
        }
    }
    shuffle($allSeats);
    $seats = implode(",", array_slice($allSeats, 0, $qty));
}

// Price calculation
$price = ($type == 'normal') ? 14 : (($type == 'premium') ? 21 : 32);
$total = $price * $qty;

$query = "INSERT INTO bookings (user_id, movie_name, show_date, show_time, ticket_type, ticket_qty, seats, total_price)
          VALUES ('$user_id', '$movie', '$date', '$time', '$type', '$qty', '$seats', '$total')";

if (mysqli_query($con, $query)) {
    echo "<script>alert('Booking successful!'); window.location='book_ticket.php';</script>";
} else {
    echo "Error: " . mysqli_error($con);
}
