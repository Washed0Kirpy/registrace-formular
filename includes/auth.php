<?php
session_start();
require_once "db.php";

function registerUser($username, $password) {
    global $conn;

    if (!preg_match("/^[a-zA-Z0-9_]{3,20}$/", $username))
        return "Invalid username (3–20 chars, alphanumeric only).";

    if (strlen($password) < 6)
        return "Password must be at least 6 characters.";

    $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0)
        return "Username already exists.";

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed);

    return $stmt->execute() ? true : "Error creating account.";
}

function loginUser($username, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0)
        return false;

    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        return true;
    }

    return false;
}

function isLogged() {
    return isset($_SESSION["user_id"]);
}

function getUser() {
    global $conn;
    if (!isLogged()) return null;

    $id = $_SESSION["user_id"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}
