<?php
session_start();
require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    header("Location: login.php?msg=All fields are required");
    exit();
}

$stmt = $conn->prepare(
    "SELECT id, fullname, password FROM users WHERE email = ?"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: login.php?msg=Invalid email or password");
    exit();
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    header("Location: login.php?msg=Invalid email or password");
    exit();
}

/* login success */
$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["fullname"];

header("Location: dashboard.php");
exit();