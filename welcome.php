<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Welcome</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Welcome 🎉</h2>
  <p>Hello, <?php echo $_SESSION['username']; ?> 👋</p>
  <form action="logout.php" method="post">
    <button type="submit">Logout</button>
  </form>
</div>
</body>
</html>
