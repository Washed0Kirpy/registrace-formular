<?php
require_once "includes/auth.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (loginUser($_POST["username"], $_POST["password"])) {
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<div class="form">
    <div class="form-header">
        <img src="image/apexlogo.png">
        <h2>Login</h2>
    </div>

    <form method="POST">
        <input name="username" placeholder="Username" required>
        <input name="password" type="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p style="color:red;"><?= $msg ?></p>
</div>

</body>
</html>
