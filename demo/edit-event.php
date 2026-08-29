<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lifeline_db");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM events WHERE id=$id");
$event = $result->fetch_assoc();

if (isset($_POST['update_event'])) {
    $title = $_POST['title'];
    $date = $_POST['event_date'];
    $location = $_POST['location'];
    $details = $_POST['details'];

    $sql = "UPDATE events SET title=?, event_date=?, location=?, details=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $title, $date, $location, $details, $id);
    $stmt->execute();

    header("Location: admin-events.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Event</title>
</head>
<body>
  <h1>Edit Event</h1>
  <form method="POST">
    <input type="text" name="title" value="<?= $event['title'] ?>" required>
    <input type="date" name="event_date" value="<?= $event['event_date'] ?>" required>
    <input type="text" name="location" value="<?= $event['location'] ?>" required>
    <textarea name="details" required><?= $event['details'] ?></textarea>
    <button type="submit" name="update_event">Update Event</button>
  </form>
</body>
</html>
