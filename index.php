<?php
require_once "includes/auth.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password2 = $_POST["password2"];

    if ($password !== $password2) {
        $msg = "Passwords do not match.";
    } else {
        $result = registerUser($username, $password);

        if ($result === true) {
            header("Location: login.php?registered=1");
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
    <script src="script/script.js" defer></script>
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
                    <div class="form-main">
                        <div class="form-main-inputs">
                            <div class="form-main-inputs-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
                                </svg>
                                <label for="username">Username</label>
                            </div>
                            <input name="username" type="text" placeholder="Username (alphanumeric only)" required>  
                        </div>

                        <div class="form-main-inputs">
                            <div class="form-main-inputs-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75"/>
                                </svg>
                                <label for="password">Password</label>
                            </div>
                            <input name="password" type="password" placeholder="Enter your password" required>  
                        </div>

                        <div class="form-main-inputs">
                            <div class="form-main-inputs-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75"/>
                                </svg>
                                <label for="password2">Confirm Password</label>
                            </div>
                            <input name="password2" type="password" placeholder="Confirm your password" required>  
                        </div>
                    </div>

                    <p style="color:red; margin-top:10px;"><?= $msg ?></p>

                    <div class="form-buttons" style="margin-top:25px;">
                        <button type="submit" style="padding:12px; width:100%;">Create Account</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
