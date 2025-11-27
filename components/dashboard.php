<?php
require_once "includes/auth.php";
if (!isLogged()) { header("Location: login.php"); exit; }
$user = getUser();
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>

<h1>Hello, <?= htmlspecialchars($user["username"]) ?></h1>
<a href="profile.php">Edit profile</a><br>
<a href="logout.php">Logout</a>

</body>
</html>
