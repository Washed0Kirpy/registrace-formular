<?php
require_once "includes/auth.php";
if (!isLogged()) { 
    header("Location: login.php");
    exit; 
}

$user = getUser();
$msg = "";

// --- CHANGE USERNAME ---
if (isset($_POST["change_username"])) {
    $newUsername = trim($_POST["new_username"]);

    // Validate username format
    if (!preg_match("/^[a-zA-Z0-9_]{3,20}$/", $newUsername)) {
        $msg = "Invalid username format.";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? AND id != ?");
        $stmt->bind_param("si", $newUsername, $user["id"]);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $msg = "Username already exists.";
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
            $stmt->bind_param("si", $newUsername, $user["id"]);
            if ($stmt->execute()) {
                $msg = "Username updated!";
                $user["username"] = $newUsername;
            } else {
                $msg = "Error updating username.";
            }
        }
    }
}

// --- CHANGE EMAIL ---
if (isset($_POST["change_email"])) {
    $newEmail = trim($_POST["new_email"]);

    // Validate email format
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email address.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? AND id != ?");
        $stmt->bind_param("si", $newEmail, $user["id"]);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $msg = "Email already in use.";
        } else {
            $stmt = $conn->prepare("UPDATE users SET email=? WHERE id=?");
            $stmt->bind_param("si", $newEmail, $user["id"]);
            if ($stmt->execute()) {
                $msg = "Email updated!";
                $user["email"] = $newEmail;
            } else {
                $msg = "Error updating email.";
            }
        }
    }
}

// --- CHANGE PASSWORD ---
if (isset($_POST["change_password"])) {
    $old = $_POST["old_password"];
    $new = $_POST["new_password"];
    $new2 = $_POST["confirm_new_password"];

    // Get current password hash
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user["id"]);
    $stmt->execute();
    $hash = $stmt->get_result()->fetch_assoc()["password"];

    if (!password_verify($old, $hash)) {
        $msg = "Old password is incorrect.";
    } elseif ($new !== $new2) {
        $msg = "New passwords do not match.";
    } elseif (strlen($new) < 6) {
        $msg = "New password must have at least 6 characters.";
    } else {
        $newHash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $newHash, $user["id"]);
        if ($stmt->execute()) {
            $msg = "Password changed!";
        } else {
            $msg = "Error changing password.";
        }
    }
}

// --- UPLOAD AVATAR ---
if (isset($_POST["upload_avatar"])) {
    if (isset($_FILES["avatar"]) && $_FILES["avatar"]["error"] === 0) {

        $filename = $_FILES["avatar"]["name"];
        $tmp = $_FILES["avatar"]["tmp_name"];
        $size = $_FILES["avatar"]["size"];

        // Validate file extension
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png"];

        if (!in_array($ext, $allowed)) {
            $msg = "Only JPG/PNG allowed.";
        } elseif ($size > 2000000) { // 2 MB
            $msg = "File too large (max 2MB).";
        } else {
            // Generate a unique name for the avatar
            $newName = "avatar_" . $user["id"] . "." . $ext;
            $path = "uploads/avatars/" . $newName;

            if (move_uploaded_file($tmp, $path)) {
                // Update avatar in the database
                $stmt = $conn->prepare("UPDATE users SET avatar=? WHERE id=?");
                $stmt->bind_param("si", $newName, $user["id"]);
                if ($stmt->execute()) {
                    $user["avatar"] = $newName;
                    $msg = "Avatar updated!";
                } else {
                    $msg = "Error updating avatar.";
                }
            } else {
                $msg = "Upload failed.";
            }
        }
    } else {
        $msg = "No file uploaded or there was an error.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<main>
    <section>
        <div class="form" style="max-width: 650px;">
            <div class="form-header">
                <img src="image/apexlogo.png" alt="">
                <h2>Your Profile</h2>
            </div>

            <p style="color: yellow; text-align:center; margin-bottom:20px;"><?= $msg ?></p>

            <!-- AVATAR -->
            <div style="text-align:center;">
                <img src="uploads/avatars/<?= htmlspecialchars($user["avatar"]) ?>" 
                     style="width: 120px; height:120px; border-radius:50%; border:2px solid white; object-fit:cover;">
            </div>

            <form method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
                <label style="color:white;">Change avatar</label>
                <input type="file" name="avatar" required>
                <button type="submit" name="upload_avatar">Upload Avatar</button>
            </form>

            <hr style="margin:20px 0; border-color:#444;">

            <!-- USERNAME -->
            <form method="POST">
                <label style="color:white;">Change username</label>
                <input name="new_username" value="<?= htmlspecialchars($user["username"]) ?>" required>
                <button name="change_username">Save</button>
            </form>

            <!-- EMAIL -->
            <form method="POST">
                <label style="color:white;">Change email</label>
                <input name="new_email" value="<?= htmlspecialchars($user["email"]) ?>">
                <button name="change_email">Save</button>
            </form>

            <!-- PASSWORD -->
            <form method="POST">
                <label style="color:white;">Old password</label>
                <input type="password" name="old_password" required>

                <label style="color:white;">New password</label>
                <input type="password" name="new_password" required>

                <label style="color:white;">Confirm new password</label>
                <input type="password" name="confirm_new_password" required>

                <button name="change_password">Change Password</button>
            </form>

            <hr style="margin:20px 0; border-color:#444;">

            <a href="dashboard.php" style="color:white;">⬅ Back to Dashboard</a>
            <br>
            <a href="logout.php" style="color:red;">Logout</a>

        </div>
    </section>
</main>

</body>
</html>
