<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Login</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>
  <p><a href="register.php">Create new account</a></p>

<?php
if (isset($_POST['login'])) {
  $u = $_POST['username'];
  $p = $_POST['password'];

  $res = $conn->query("SELECT * FROM users WHERE username='$u'");
  if ($res && $res->num_rows == 1) {
    $row = $res->fetch_assoc();
    if (password_verify($p, $row['password'])) {
      $_SESSION['username'] = $u;
      header("Location: welcome.php");
      exit();
    } else {
      echo "<p>Invalid password</p>";
    }
  } else {
    echo "<p>User not found</p>";
  }
}
?>
</div>
</body>
</html>
