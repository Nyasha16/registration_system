<?php
session_start();
require_once __DIR__ . "/config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Optional: fetch all users to display (example feature)
$stmt = $conn->prepare("SELECT id, fullname, email, created_at FROM users");
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin:0; padding:0; }
        .header { background: #1d2671; color: white; padding: 15px 30px; display:flex; justify-content: space-between; align-items: center; }
        .header h1 { margin:0; font-size: 24px; }
        .header a button { background:#c33764; border:none; padding:8px 16px; border-radius:6px; color:white; cursor:pointer; }
        .container { padding: 20px 30px; }
        .welcome { margin-bottom: 20px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: left; }
        th { background: #1d2671; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
    </style>
</head>

<body>

<div class="header">
    <h1>Dashboard</h1>
    <a href="logout.php"><button>Logout</button></a>
</div>

<div class="container">
    <div class="welcome">
        Hello, <strong><?php echo htmlspecialchars($_SESSION["user_name"]); ?></strong>! Welcome to your dashboard.
    </div>

    <h2>All Registered Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Registered At</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo $user['created_at']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>