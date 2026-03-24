<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="form-box">
    <h2>Create Account</h2>

    <form action="process_register.php" method="POST" onsubmit="return validateForm()">
        <input type="text" name="fullname" id="fullname" placeholder="Full Name">
        <input type="email" name="email" id="email" placeholder="Email Address">
        <input type="password" name="password" id="password" placeholder="Password">
        <button type="submit">Register</button>
    </form>

    <?php
    if (isset($_GET["msg"])) {
        echo "<p class='msg'>" . htmlspecialchars($_GET["msg"]) . "</p>";
    }
    ?>
</div>

<script src="js/validation.js"></script>
</body>
</html>