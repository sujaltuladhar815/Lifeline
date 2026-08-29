<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = $conn->real_escape_string($_POST['fullname']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $blood_group = $conn->real_escape_string($_POST['blood_group']);
    $address = $conn->real_escape_string($_POST['address']);
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : NULL;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : NULL;
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("Passwords do not match!");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM registered WHERE email='$email'");
    if ($check->num_rows > 0) {
        die("Email already registered!");
    }

    $stmt = $conn->prepare("INSERT INTO registered 
        (fullname, contact, blood_group, address, latitude, longitude, email, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssddss", $fullname, $contact, $blood_group, $address, $latitude, $longitude, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "
        <div style='font-family: Montserrat, sans-serif; text-align:center; margin-top:50px;'>
            <h2>Registration Successful!</h2>
            <p>You will be redirected to the login page in 3 seconds.</p>
        </div>
        <script>
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 3000); // 3000ms = 3 seconds
        </script>
        ";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
