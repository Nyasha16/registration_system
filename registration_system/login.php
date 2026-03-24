<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="form-box">
    <h2>Login</h2>

    <form action="process_login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php
    if (isset($_GET["msg"])) {
        echo "<p class='msg error'>" . htmlspecialchars($_GET["msg"]) . "</p>";
    }
    ?>
</div>
</body>
</html>