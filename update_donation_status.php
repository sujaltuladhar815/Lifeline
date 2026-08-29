<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lifeline_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) die("DB error");

$id = $_GET['id'];    
$new_status = $_GET['status'];  
$userQuery = $conn->query("
    SELECT donations.user_id, registered.blood_group 
    FROM donations 
    JOIN registered ON donations.user_id = registered.id
    WHERE donations.id = $id
");

$data = $userQuery->fetch_assoc();
$blood_group = $data['blood_group'];

$conn->query("UPDATE donations SET status='$new_status' WHERE id=$id");
if ($new_status == "completed") {
    $conn->query("
        UPDATE blood_stock 
        SET units = units + 1 
        WHERE blood_group = '$blood_group'
    ");
}

echo "<script>alert('Donation status updated.'); window.location.href='manage_donations.php';</script>";
