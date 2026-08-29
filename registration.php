<?php
session_start();
$servername = "localhost";
$username = "root";    
$password = "";         
$dbname = "lifeline_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to make a request.'); window.location.href='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $blood_group = trim($_POST['blood']);
    $hospital = trim($_POST['hospital']);
    $message = trim($_POST['message']);

    if (empty($blood_group) || empty($hospital)) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO requests (user_id, blood_group, hospital, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $blood_group, $hospital, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Your blood request has been submitted successfully!'); window.location.href='registration.php';</script>";
    } else {
        echo "<script>alert('Error submitting request. Please try again later.'); window.history.back();</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>LifeLine</title>
<link rel="stylesheet" href="style.css" />
<link rel="stylesheet" href="registration.css" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Patrick+Hand&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="shortcut icon" href="image/icon.png" type="image/x-icon" />
</head>
<body>

<?php include 'nav.php'; ?>

<?php
$user_id = $_SESSION['user_id'];
$notify = $conn->query("
    SELECT blood_group, hospital, status 
    FROM requests 
    WHERE user_id = $user_id 
    ORDER BY request_date DESC 
    LIMIT 1
");

if ($notify && $notify->num_rows > 0) {
    $request = $notify->fetch_assoc();
    if ($request['status'] === 'approved') {
        echo "
        <div style='background:#d4edda; color:#155724; padding:12px; text-align:center; font-weight:600; border:1px solid #c3e6cb; margin-bottom:15px;'>
            ✅ Your blood request for <strong>{$request['blood_group']}</strong> has been <strong>approved</strong>! 
            Hospital: <strong>{$request['hospital']}</strong>.
        </div>";
    } elseif ($request['status'] === 'cancelled') {
        echo "
        <div style='background:#f8d7da; color:#721c24; padding:12px; text-align:center; font-weight:600; border:1px solid #f5c6cb; margin-bottom:15px;'>
            ❌ Your blood request for <strong>{$request['blood_group']}</strong> has been <strong>cancelled</strong>.
            Hospital: <strong>{$request['hospital']}</strong>.
        </div>";
    } elseif ($request['status'] === 'pending') {
        echo "
        <div style='background:#fff3cd; color:#856404; padding:12px; text-align:center; font-weight:600; border:1px solid #ffeeba; margin-bottom:15px;'>
            ⏳ Your blood request for <strong>{$request['blood_group']}</strong> is <strong>pending</strong>. Please wait for an eligible donor to be found.
        </div>";
    }
}
?>


<div class="container">
  <div class="main-container">
    <div class="request-container">
      <h2>Request Blood</h2>
      <form action="" method="POST">
        <label for="blood">Required Blood Group</label>
        <select id="blood" name="blood" required>
          <option value="">Select</option>
          <option value="A+">A+</option>
          <option value="A-">A-</option>
          <option value="B+">B+</option>
          <option value="B-">B-</option>
          <option value="AB+">AB+</option>
          <option value="AB-">AB-</option>
          <option value="O+">O+</option>
          <option value="O-">O-</option>
        </select>

        <label for="hospital">Hospital Name</label>
        <input type="text" id="hospital" name="hospital" placeholder="Enter hospital name" required />

        <label for="message">Additional Information</label>
        <textarea id="message" name="message" placeholder="Provide details (e.g., urgency, condition)"></textarea>

        <button type="submit">Submit Request</button>
        <p class="note">We’ll contact you once a matching donor is found.</p>
      </form>
    </div>
  </div>

  <div class="side-container">
    <h3>Let's Walk Together</h3>
    <hr />
    <div class="card">
      <img src="image/card.jpg" alt="Blood donation card" />
    </div>
    <div class="para">
      <p>We provide a single edge for donors and recipients to find each other quickly and effortlessly.</p>
      <p>As a registered donor on lifeline.com, you might receive calls from recipients. Please comply with their requests based on your availability.</p>
      <p>Kindly spread the word — let’s walk together to save lives and humanity.</p>
    </div>
  </div>
</div>

<?php $conn->close(); ?>
</body>
</html>
