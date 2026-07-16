<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "movie_website");

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get user input
$input = $_POST['username']; // This can be username or email
$password = $_POST['password'];

// Find user by username or email
$query = "SELECT * FROM users WHERE username='$input' OR email='$input'";
$result = mysqli_query($con, $query);

// If user found
if ($row = mysqli_fetch_assoc($result)) {
    // Verify password
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        echo "<script>alert('Login Successful!'); window.location='book_ticket.php';</script>";
    } else {
        echo "<script>alert('Wrong Password'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('User not found'); window.location='login.php';</script>";
}

mysqli_close($con);
?>
