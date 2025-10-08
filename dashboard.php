<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
body { font-family: Arial; background: #f0f2f5; padding: 50px; }
.container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align:center; }
a { display:inline-block; margin-top:20px; text-decoration:none; background:#3498db; color:#fff; padding:10px 20px; border-radius:5px; }
a:hover { background:#2980b9; }
</style>
</head>
<body>
<div class="container">
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
<p>This is your secure dashboard.</p>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
