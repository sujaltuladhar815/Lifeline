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
if (isset($_POST['add_event'])) {
  $event_name = $_POST['event_name'];
  $location = $_POST['location'];
  $latitude = $_POST['latitude'];
  $longitude = $_POST['longitude'];
  $event_date = $_POST['event_date'];
  $details = $_POST['details'];
  $targetDir = "uploads/";
  if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
  }
  $fileName = basename($_FILES["picture"]["name"]);
  $targetFilePath = $targetDir . $fileName;
  move_uploaded_file($_FILES["picture"]["tmp_name"], $targetFilePath);

  $stmt->close();
}
if (isset($_POST['participate'])) {
  if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to participate in events.');</script>";
  } else {
    $user_id = $_SESSION['user_id'];
    $event_id = $_POST['event_id'];
    $check = $conn->query("SELECT * FROM participants WHERE user_id='$user_id' AND event_id='$event_id'");
    if ($check->num_rows > 0) {
      echo "<script>alert('You have already joined this event.');</script>";
    } else {
      $insert = $conn->query("INSERT INTO participants (user_id, event_id) VALUES ('$user_id', '$event_id')");
      if ($insert) {
        echo "<script>alert('Successfully joined the event!');</script>";
      } else {
        echo "<script>alert('Error joining the event.');</script>";
      }
    }
  }
}

$result = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lifeline - Events</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <script src="box.js"></script>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="shortcut icon" href="image/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="complex.css">
</head>
<body>
  <?php include 'nav.php'; ?>

  <header class="header">
    <h1>Lifeline Events</h1>
    <p>Stay updated with our upcoming blood donation camps and health programs.</p>
  </header>

  <section class="events">
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="event-card">
        <img src="<?php echo htmlspecialchars($row['picture']); ?>" alt="Event Image">
        <h2><?php echo htmlspecialchars($row['event_name']); ?></h2>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($row['event_date']); ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
        <p><strong>Details:</strong> <?php echo htmlspecialchars($row['details']); ?></p>
        <form method="POST" action="">
          <input type="hidden" name="event_id" value="<?php echo $row['event_id']; ?>">
          <button type="submit" name="participate" class="btn">Participate</button>
        </form>
      </div>
    <?php endwhile; ?>
  </section>


  <div class="footer">
    <div class="footer-row">
      <div class="col-4">
        <img src="image/white.png" alt="" width="100px">
        <p>Every donor counts, every live matters</p>
      </div>
      <div class="col-4">
        <h3>Quick Links</h3>
        <hr>
        <ul>
          <li>Home</li>
          <li>Donate Now</li>
          <li>Register</li>
          <li>Events</li>
        </ul>
      </div>
      <div class="col-4">
        <h3>Contact Us</h3>
        <hr>
        <p>Email: info@lifeline.com</p>
        <p>Phone: +977 9812345678</p>
        <p>Phone: +977 9876543219</p>
      </div>
      <div class="col-4">
        <h3>Follow us on:</h3>
        <hr>
        <div class="icons">
          <a href="https://tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
          <a href="https://twitter.com" target="_blank"><i class="fa-brands fa-twitter"></i></a>
          <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
          <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>
    </div>
    <hr class="long">
    <h4>© 2025 Lifeline. All rights reserved</h4>
  </div>
</body>
</html>
