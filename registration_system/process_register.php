<?php
require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit();
}

$name = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($name === "" || $email === "" || $password === "") {
    header("Location: register.php?msg=All fields are required");
    exit();
}

if (strlen($password) < 6) {
    header("Location: register.php?msg=Password must be at least 6 characters");
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)"
);

try {
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    $stmt->execute();
    header("Location: register.php?msg=Registration successful");
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        header("Location: register.php?msg=Email already exists");
    } else {
        header("Location: register.php?msg=Something went wrong");
    }
}

$stmt->close();
$conn->close();