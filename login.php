<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = $_POST['login']; 
    $password = $_POST['password'];

    $sql = "SELECT * FROM registered WHERE email=? OR fullname=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $login_input, $login_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin-dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();

        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email or name.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lifeline - Login</title>
    <link rel="shortcut icon" href="image/icon.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Patrick+Hand&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="login.css"> -->
     <link rel="stylesheet" href="register.css">
</head>
<body>

    <?php if(isset($error) && $error != ""): ?>
        <div class="message-container">
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="login-container login">
        <div class="header">
            <img src="image/logo.png" alt="Lifeline Logo">
            <h2>LOG IN</h2>
        </div>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="login">Email or Full Name</label>
                <input type="text" id="login" name="login" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
        <div class="register-link">
            <p>New user? <a href="register.html">Register here</a></p>
        </div>
    </div>
</body>
</html>
