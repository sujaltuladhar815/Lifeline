<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_appointment'])) {
    $donation_id = $_POST['donation_id'];
    $status = $_POST['status'];

    $donation = $conn->query("SELECT * FROM donations WHERE id = $donation_id")->fetch_assoc();
    if ($donation) {
        $stmt = $conn->prepare("UPDATE donations SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $donation_id);
        $stmt->execute();
        $stmt->close();

        // Update stock if completed
        if ($status === 'completed') {
            $user = $conn->query("SELECT blood_group FROM registered WHERE id = ".$donation['user_id'])->fetch_assoc();
            $blood_group = $user['blood_group'] ?? null;

            if ($blood_group) {
                $stmt2 = $conn->prepare("UPDATE blood_stock SET units = units + 1 WHERE blood_group = ?");
                $stmt2->bind_param("s", $blood_group);
                $stmt2->execute();
                $stmt2->close();
            }
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$donations = $conn->query("
    SELECT d.id, d.user_id, d.blood_group, d.appointment_date, d.status, r.fullname
    FROM donations d
    JOIN registered r ON d.user_id = r.id
    ORDER BY id ASC
");

$totalDonations = $conn->query("SELECT COUNT(*) AS total FROM donations")->fetch_assoc()['total'];
$pendingDonations = $conn->query("SELECT COUNT(*) AS total FROM donations WHERE status='pending'")->fetch_assoc()['total'];
$completedDonations = $conn->query("SELECT COUNT(*) AS total FROM donations WHERE status='completed'")->fetch_assoc()['total'];
$cancelledDonations = $conn->query("SELECT COUNT(*) AS total FROM donations WHERE status='cancelled'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Donor Appointments</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dashboard.css">
<style>
body {
  /* font-family: 'Montserrat', sans-serif; */
  background: #f5f5f5;
  margin: 0;
  padding: 0;
}

.main-content {
  padding: 30px;
  margin-left: 270px;
  margin-right: 40px;
}

/* Headings */
h1 {
  color: #c62828;
  margin-bottom: 20px;
  font-size: 26px;
}

/* Analytics cards */
.analytics-cards {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 25px;
}

.card {
  flex: 1;
  min-width: 200px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  padding: 20px;
  text-align: center;
  border-top: 5px solid #c62828;
}

.card h3 {
  margin: 0;
  color: #c62828;
  font-size: 18px;
}

.card p {
  font-size: 22px;
  font-weight: 600;
  color: #333;
  margin-top: 5px;
}

/* Table */
.requests-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  background-color: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.requests-table th, .requests-table td {
  border: 1px solid #ddd;
  padding: 12px 15px;
  text-align: center;
}

.requests-table th {
  background-color: #c62828;
  color: white;
  font-weight: 600;
  position: sticky;
  top: 0;
  z-index: 1;
}

.requests-table tr:nth-child(even) {
  background-color: #f9f9f9;
}

.requests-table tr:hover {
  background-color: #f1f1f1;
}

/* Status Colors */
.status-pending { color: orange; font-weight: bold; }
.status-completed { color: green; font-weight: bold; }
.status-cancelled { color: red; font-weight: bold; }

/* Form Controls */
form {
  display: flex;
  align-items: center;
  gap: 6px;
  justify-content: center;
}

select {
  padding: 6px 8px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

button {
  padding: 6px 12px;
  background: #c62828;
  color: #fff;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.2s ease;
}

button:hover {
  background: #a81d1d;
}
</style>
</head>
<body>

<div class="dashboard">
  <?php include 'sidebar.php'; ?>
  <div class="main-content">
    <h1>Donor Appointments Analytics</h1>

    <div class="analytics-cards">
      <div class="card">
        <h3>Total Donations</h3>
        <p><?= $totalDonations ?></p>
      </div>
      <div class="card">
        <h3>Pending</h3>
        <p><?= $pendingDonations ?></p>
      </div>
      <div class="card">
        <h3>Completed</h3>
        <p><?= $completedDonations ?></p>
      </div>
      <div class="card">
        <h3>Cancelled</h3>
        <p><?= $cancelledDonations ?></p>
      </div>
    </div>

    <h1>All Donor Appointments</h1>
    <table class="requests-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Donor Name</th>
          <th>Blood Group</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if($donations->num_rows > 0): ?>
          <?php while($row = $donations->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['fullname']) ?></td>
              <td><?= $row['blood_group'] ?></td>
              <td><?= date('d-m-Y', strtotime($row['appointment_date'])) ?></td>
              <td class="status-<?= strtolower($row['status']) ?>">
                <?= ucfirst($row['status']) ?>
              </td>
              <td>
                <form method="POST">
                  <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
                  <select name="status">
                    <?php foreach(['pending','completed','cancelled'] as $s): ?>
                      <option value="<?= $s ?>" <?= $row['status']==$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" name="update_appointment">Save</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" style="text-align:center;">No appointments found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
