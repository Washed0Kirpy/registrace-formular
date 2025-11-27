<?php
require_once "includes/auth.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $pass = $_POST["password"];
    $pass2 = $_POST["password2"];

    if ($pass !== $pass2) {
        $msg = "Passwords do not match!";
    } else {
        $result = registerUser($username, $pass);

        if ($result === true) {
            header("Location: index.php?registered=1");
            exit;
        } else {
            $msg = $result;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrace</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<main>
<section>
    <div class="form">
        <div class="form-header">
            <img src="image/apexlogo.png" alt="LogoApex">
            <h2>Create an account</h2>
        </div>

        <form method="POST">
            <input name="username" type="text" placeholder="Username">
            <input name="password" type="password" placeholder="Password">
            <input name="password2" type="password" placeholder="Confirm Password">
            <button type="submit">Register</button>
        </form>

        <p><?= $msg ?></p>
    </div>
</section>
</main>

</body>
</html>
