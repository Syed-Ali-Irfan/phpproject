<?php include 'header.php'; ?>
<?php
$con = mysqli_connect("localhost", "root", "", "movie_website");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Email format validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format'); window.location='register.php';</script>";
        exit;
    }

    // Check if username or email already exists
    $checkQuery = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $checkResult = mysqli_query($con, $checkQuery);
    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Username or Email already exists'); window.location='register.php';</script>";
        exit;
    }

    // Insert new user
    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Registered Successfully'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<section id="center" class="centre_o pt-5 pb-5">
 <div class="container-xl text-center text-white">
   <h1 class="font_60">Register</h1>
   <h5><a class="text-light" href="index.php">Home</a> 
   <span class="mx-2 text-muted">/</span> Register</h5>
 </div>
</section>

<form action="" method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="submit" value="Register">
</form>

<style>
form {
  width: 320px;
  margin: 100px auto;
  padding: 30px;
  background: #f8f9fa;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  font-family: 'Segoe UI', sans-serif;
}
form input {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 16px;
  transition: 0.3s;
}
form input:focus {
  border-color: #007bff;
  outline: none;
}
form input[type="submit"] {
  background-color: #007bff;
  color: white;
  cursor: pointer;
}
form input[type="submit"]:hover {
  background-color: #0056b3;
}
</style>

<?php include 'footer.php'; ?>
