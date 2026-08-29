<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lifeline_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to continue.'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$userQuery = $conn->query("SELECT blood_group FROM registered WHERE id = $user_id");
$user = $userQuery->fetch_assoc();
$blood_group = $user['blood_group'];
$checkDonation = $conn->query("
    SELECT appointment_date FROM donations
    WHERE user_id = $user_id AND status = 'completed'
    ORDER BY appointment_date DESC LIMIT 1
");
$eligible = true;
$eligibilityMessage = "";

// Check last donation
if ($checkDonation->num_rows > 0) {

    $lastDonation = $checkDonation->fetch_assoc();

    // Convert both dates to pure YYYY-MM-DD (no time)
    $lastDate = strtotime(date("Y-m-d", strtotime($lastDonation['appointment_date'])));
    $today = strtotime(date("Y-m-d"));

    // Days passed since last donation
    $daysPassed = floor(($today - $lastDate) / 86400);

    // Prevent negative results (in case of future timestamps)
    if ($daysPassed < 0) {
        $daysPassed = 0;
    }

    // Check 90-day rule
    if ($daysPassed < 90) {
        $eligible = false;
        $remaining = 90 - $daysPassed;
        $eligibilityMessage = "You must wait $remaining more days before donating again.";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && $eligible) {

    $appointment_date = $_POST['appointment_date'];

    if (strtotime($appointment_date) < strtotime(date("Y-m-d"))) {
        echo "<script>alert('You cannot select a past date.');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO donations (user_id, blood_group, appointment_date) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $blood_group, $appointment_date);

        if ($stmt->execute()) {
            echo "<script>alert('Appointment booked successfully!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error booking appointment. Please try again.');</script>";
        }

        $stmt->close();
    }
}

$conn->close();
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
    <link
      href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Patrick+Hand&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <link rel="shortcut icon" href="image/icon.png" type="image/x-icon" />
</head>
<body>

<?php include 'nav.php'; ?>

<div class="container">
    <div class="main-container">

        <div class="request-container">
            <h2>Book Donation Appointment</h2>

            <?php if (!$eligible): ?>
                <p style="color: red; font-weight: bold;">
                    <?php echo $eligibilityMessage; ?>
                </p>

            <?php else: ?>
                <form method="POST">

                    <label>Your Blood Group</label>
                    <input type="text" value="<?php echo $blood_group; ?>" disabled>

                    <label>Select Appointment Date</label>
                    <input type="date" name="appointment_date" required>

                    <button type="submit">Book Appointment</button>
                </form>
            <?php endif; ?>

        </div>

    </div>

    <div class="side-container">
    <h3>Let's Walk Together</h3>
    <hr />
    <div class="card">
      <img src="image/card.jpg" alt="Blood donation card" />
    </div>
    <div class="para">
      <p>
        We provide a single edge for donors and recipients to find each other quickly and effortlessly.
      </p>
      <p>
        As a registered donor on lifeline.com, you might receive calls from recipients. Please comply with their requests based on your availability.
      </p>
      <p>
        Kindly spread the word — let’s walk together to save lives and humanity.
      </p>
    </div>
  </div>
</div>

</body>
</html>
