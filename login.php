<?php include 'header.php'; ?>

<section id="center" class="centre_o pt-5 pb-5">
 <div class="container-xl">
  <div class="row centre_o1 text-center">
    <div class="col-md-12">
      <h1 class="text-white font_60">Login</h1>
      <h5 class="mb-0 mt-3 fw-normal col_oran">
        <a class="text-light" href="index.php">Home</a>
        <span class="mx-2 text-muted">/</span> Login
      </h5>
    </div>
  </div>
 </div>
</section>

<div class="border_dashed"></div>

<form action="login_user.php" method="POST">
    <input type="text" name="username" placeholder="Username or Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="submit" value="Login">
</form>

<style>
/* Login Form Styling */
form {
  width: 320px;
  margin: 100px auto;
  padding: 30px;
  background: #f8f9fa;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  font-family: 'Segoe UI', sans-serif;
}

form input[type="text"],
form input[type="password"] {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 16px;
  transition: 0.3s;
}

form input[type="text"]:focus,
form input[type="password"]:focus {
  border-color: #007bff;
  outline: none;
}

form input[type="submit"] {
  width: 100%;
  padding: 12px;
  background-color: #007bff;
  color: white;
  border: none;
  font-size: 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  margin-top: 10px;
}

form input[type="submit"]:hover {
  background-color: #0056b3;
}
</style>

<?php include 'footer.php'; ?>
